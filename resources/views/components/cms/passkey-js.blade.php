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
            if (!res.ok) {
                const galat = new Error(data.pesan || data.message || "Permintaan gagal (" + res.status + ").");
                galat.status = res.status;
                galat.kode = data.kode;
                throw galat;
            }
            return data;
        };

        // Pesan yang bisa dipahami untuk galat bawaan browser
        const pesanGalat = (e) => {
            if (e.name === "NotAllowedError") return "Dibatalkan, atau tidak ada passkey untuk situs ini di perangkat.";
            if (e.name === "InvalidStateError") return "Perangkat ini sudah terdaftar.";
            if (e.name === "SecurityError") return "Passkey butuh HTTPS (atau http://localhost saat pengembangan).";
            return e.message || "Terjadi kesalahan.";
        };

        // Penanda di browser ini (bukan data rahasia): perangkat ini sudah punya passkey untuk CMS,
        // dipakai halaman login untuk langsung meminta wajah/sidik jari.
        const KUNCI = "qc_passkey", KUNCI_TOLAK = "qc_passkey_nanti";
        const simpanan = {
            baca: (k) => { try { return localStorage.getItem(k); } catch { return null; } },
            tulis: (k, v) => { try { v === null ? localStorage.removeItem(k) : localStorage.setItem(k, v); } catch {} },
        };
        const ua = navigator.userAgent;
        const ios = /iPhone|iPad/.test(ua) || (/Mac/.test(ua) && navigator.maxTouchPoints > 1);

        return {
            terdaftar: () => simpanan.baca(KUNCI) === "1",
            tandai: (ya) => simpanan.tulis(KUNCI, ya ? "1" : null),
            ditolak: () => simpanan.baca(KUNCI_TOLAK) === "1",
            tolak: () => simpanan.tulis(KUNCI_TOLAK, "1"),

            // Nama cara buka kunci di perangkat ini, untuk tulisan tombol
            metode: () => ios ? "Face ID / Touch ID" : /Android/.test(ua) ? "wajah / sidik jari"
                : /Mac/.test(ua) ? "Touch ID" : /Windows/.test(ua) ? "Windows Hello" : "biometrik perangkat",
            namaPerangkat: () => /iPhone/.test(ua) ? "iPhone" : ios ? "iPad" : /Android/.test(ua) ? "Ponsel Android"
                : /Mac/.test(ua) ? "Mac" : /Windows/.test(ua) ? "PC Windows" : "Perangkat",
            // Perangkat punya pembaca wajah/sidik jari (atau PIN perangkat) bawaan
            adaBiometrik: async () => {
                try { return await PublicKeyCredential.isUserVerifyingPlatformAuthenticatorAvailable(); } catch { return false; }
            },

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
