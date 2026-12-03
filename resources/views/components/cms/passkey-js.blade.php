{{-- Fungsi browser untuk passkey (WebAuthn), dipakai halaman login dan halaman Keamanan --}}
<script>
    window.PasskeyQC = (() => {
        const token = () => document.querySelector("meta[name=csrf-token]").content;

        // Server menandai data biner sebagai "=?BINARY?B?<base64>?="; di sini dijadikan ArrayBuffer
        const keBuffer = (obj) => {
            const awal = "=?BINARY?B?", akhir = "?=";
            for (const kunci in obj) {
                const v = obj[kunci];
                if (typeof v === "string" && v.startsWith(awal) && v.endsWith(akhir)) {
                    obj[kunci] = Uint8Array.from(atob(v.slice(awal.length, -akhir.length)), (c) => c.charCodeAt(0)).buffer;
                } else if (v && typeof v === "object") {
                    keBuffer(v);
                }
            }
            return obj;
        };
        const keBase64 = (buffer) => btoa(String.fromCharCode(...new Uint8Array(buffer)));

        const kirim = async (url, isi, metode = "POST") => {
            const res = await fetch(url, {
                method: metode,
                headers: { "Content-Type": "application/json", Accept: "application/json", "X-CSRF-TOKEN": token() },
                body: isi ? JSON.stringify(isi) : null,
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(data.pesan || data.message || "Permintaan gagal (" + res.status + ").");
            return data;
        };

        // Pesan yang bisa dipahami untuk galat bawaan browser
        const pesanGalat = (e) => {
            if (e.name === "NotAllowedError") return "Dibatalkan, atau tidak ada passkey untuk situs ini di perangkat.";
            if (e.name === "InvalidStateError") return "Perangkat ini sudah terdaftar.";
            if (e.name === "SecurityError") return "Passkey butuh HTTPS (atau http://localhost saat pengembangan).";
            return e.message || "Terjadi kesalahan.";
        };

        return {
            // Passkey terikat ke nama domain, jadi tidak bisa dipakai di alamat IP (mis. 127.0.0.1)
            dukung: () => !!(window.PublicKeyCredential && navigator.credentials && window.isSecureContext)
                && !/^[0-9.]+$|:/.test(location.hostname),
            pesanGalat,
            kirim,

            async daftar(urlOpsi, urlSimpan, nama) {
                const opsi = keBuffer(await kirim(urlOpsi));
                const cred = await navigator.credentials.create(opsi);
                return kirim(urlSimpan, {
                    nama,
                    clientDataJSON: keBase64(cred.response.clientDataJSON),
                    attestationObject: keBase64(cred.response.attestationObject),
                });
            },

            async masuk(urlOpsi, urlMasuk) {
                const opsi = keBuffer(await kirim(urlOpsi));
                const cred = await navigator.credentials.get(opsi);
                return kirim(urlMasuk, {
                    id: keBase64(cred.rawId),
                    clientDataJSON: keBase64(cred.response.clientDataJSON),
                    authenticatorData: keBase64(cred.response.authenticatorData),
                    signature: keBase64(cred.response.signature),
                });
            },
        };
    })();
</script>
