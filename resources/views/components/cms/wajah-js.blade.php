{{-- Fungsi browser untuk face unlock lewat kamera, dipakai halaman login dan halaman Keamanan.
     Butuh PasskeyQC.kirim (components.cms.passkey-js). Pengenal wajahnya face-api (MIT) di
     public/pustaka/face-api, baru dimuat saat kamera dipakai. Yang dikirim ke server hanya ciri wajah
     (128 angka); gambar kamera tidak pernah keluar dari browser. --}}
<script>
    window.WajahQC = (() => {
        const KUNCI = "qc_wajah", KUNCI_NANTI = "qc_wajah_nanti";
        const URL_PUSTAKA = @js(asset('pustaka/face-api/face-api.esm.js'));
        const URL_MODEL = @js(asset('pustaka/face-api/model'));
        let faceapi = null, siap = null, aliran = null;

        const simpanan = {
            baca: () => { try { return localStorage.getItem(KUNCI); } catch { return null; } },
            tulis: (v) => { try { v ? localStorage.setItem(KUNCI, "1") : localStorage.removeItem(KUNCI); } catch {} },
        };
        const jeda = (ms) => new Promise((r) => setTimeout(r, ms));
        const galat = (nama, pesan) => Object.assign(new Error(pesan), { name: nama });
        const jarak = (a, b) => Math.sqrt(a.reduce((j, v, i) => j + (v - b[i]) ** 2, 0));

        // Pustaka dan tiga model (pendeteksi wajah, titik wajah, ciri wajah) dimuat sekali
        const muat = () => siap ??= (async () => {
            faceapi = await import(URL_PUSTAKA);
            if (!(await faceapi.tf.setBackend("webgl"))) await faceapi.tf.setBackend("cpu");
            await faceapi.tf.ready();
            await Promise.all([
                faceapi.nets.tinyFaceDetector.load(URL_MODEL),
                faceapi.nets.faceLandmark68Net.load(URL_MODEL),
                faceapi.nets.faceRecognitionNet.load(URL_MODEL),
            ]);
        })().catch((e) => { siap = null; throw e; });

        const kamera = async (video) => {
            aliran = await navigator.mediaDevices.getUserMedia({ video: { facingMode: "user", width: { ideal: 640 }, height: { ideal: 480 } }, audio: false });
            video.srcObject = aliran;
            await video.play();
        };
        const berhenti = (video) => {
            aliran?.getTracks().forEach((t) => t.stop());
            aliran = null;
            if (video) video.srcObject = null;
        };

        // Satu kali pengamatan: wajah terbesar di gambar beserta cirinya
        const amati = async (video) => {
            const semua = await faceapi
                .detectAllFaces(video, new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.5 }))
                .withFaceLandmarks().withFaceDescriptors();
            if (!semua.length) return null;
            const d = semua.reduce((a, b) => (b.detection.box.area > a.detection.box.area ? b : a));
            const p = d.landmarks.positions;
            return {
                jumlah: semua.length,
                // tinggi wajah dibanding tinggi gambar: terlalu kecil berarti terlalu jauh
                tinggi: d.detection.box.height / (video.videoHeight || 1),
                // posisi ujung hidung di antara dua tepi rahang: 0,5 = menghadap lurus, menjauh dari 0,5 = menoleh.
                // Foto yang dimiringkan tetap 0,5, jadi ini dipakai untuk membedakan wajah asli dari foto.
                rasio: (p[30].x - p[0].x) / ((p[16].x - p[0].x) || 1),
                // bukaan mulut: jarak bibir dalam atas-bawah dibanding lebar mulut (tertutup mendekati 0)
                mulut: Math.hypot(p[62].x - p[66].x, p[62].y - p[66].y) / (Math.hypot(p[60].x - p[64].x, p[60].y - p[64].y) || 1),
                deskriptor: Array.from(d.descriptor),
            };
        };
        // Semua pengamatan lewat sini (bisa diganti saat pengujian)
        const dalam = { amati };

        // Gerakan yang terbaca dari satu pengamatan. Gambar kamera tidak dicerminkan: menoleh ke kiri
        // (kiri orangnya sendiri) menggeser hidung ke kanan gambar, jadi rasionya membesar.
        const gerakan = (a) => a.rasio - 0.5 > 0.14 ? "kiri" : 0.5 - a.rasio > 0.14 ? "kanan" : a.mulut > 0.4 ? "mulut" : null;
        const netral = (a) => Math.abs(a.rasio - 0.5) < 0.09 && a.mulut < 0.2;

        // Bukti orang hidup: mengikuti urutan perintah acak dari server. Tiap perintah muncul setelah jeda
        // acak saat wajah sedang diam menghadap depan, dan gerakan PERTAMA sesudahnya harus sesuai perintah.
        // Video rekaman hampir pasti bergerak dengan urutan atau waktu yang salah, dan itu langsung gagal.
        const ikutiPerintah = async (video, urutan, acuan, { status = () => {}, batal = () => false } = {}) => {
            const gagal = (pesan) => galat("LivenessError", pesan);
            const lihat = async () => {
                if (batal()) throw galat("AbortError", "Dibatalkan.");
                const a = await dalam.amati(video);
                if (batal()) throw galat("AbortError", "Dibatalkan.");
                return a;
            };
            let hilang = 0, lain = 0;
            // Wajah boleh hilang sekejap, tetapi tidak lama, dan harus tetap orang yang sama
            const periksaOrang = (a) => {
                if (!a || a.jumlah > 1) { if (++hilang > 12) throw gagal("Wajah hilang dari kamera. Coba lagi."); return false; }
                hilang = 0;
                if (jarak(acuan, a.deskriptor) > 0.62) { if (++lain >= 3) throw gagal("Wajah berubah di tengah pemindaian. Coba lagi."); return false; }
                lain = 0;
                return true;
            };

            for (let i = 0; i < urutan.length; i++) {
                // Diam menghadap depan dulu selama jeda acak
                const tunggu = 500 + Math.random() * 1100;
                let mulaiDiam = null;
                const batasDiam = performance.now() + 9000;
                status("netral", i);
                while (true) {
                    if (performance.now() > batasDiam) throw gagal("Wajah tidak kembali menghadap lurus. Coba lagi.");
                    const a = await lihat();
                    if (!periksaOrang(a)) { mulaiDiam = null; await jeda(100); continue; }
                    if (!netral(a)) { mulaiDiam = null; status("netral", i); await jeda(60); continue; }
                    mulaiDiam ??= performance.now();
                    if (performance.now() - mulaiDiam >= tunggu) break;
                }

                // Perintah muncul; gerakan pertama yang terbaca harus sesuai
                status("aksi-" + urutan[i], i);
                const batasAksi = performance.now() + 6000;
                let cocok = 0, salah = 0;
                while (true) {
                    if (performance.now() > batasAksi) throw gagal("Gerakan tidak terbaca tepat waktu. Coba lagi.");
                    const a = await lihat();
                    if (!periksaOrang(a)) { await jeda(100); continue; }
                    const g = gerakan(a);
                    if (g === urutan[i]) { salah = 0; if (++cocok >= 2) break; }
                    else if (g) { cocok = 0; if (++salah >= 2) throw gagal("Gerakan tidak sesuai perintah. Coba lagi."); }
                    else { cocok = 0; salah = 0; }
                }
                status("bagus", i + 1);
            }
        };

        // Memindai sampai dapat `jumlahSampel` ciri wajah dari depan; kalau `perluTengok`, setelah itu
        // orang yang sama harus menoleh sedikit. `status(kode, n)` dipanggil untuk tulisan di layar.
        const pindai = async (video, { jumlahSampel = 1, perluTengok = false, status = () => {}, batal = () => false, batas = 25000 } = {}) => {
            const mulai = performance.now(), sampel = [];
            let tahap = "depan", tengok = 0;
            while (performance.now() - mulai < batas) {
                if (batal()) throw galat("AbortError", "Dibatalkan.");
                const a = await dalam.amati(video);
                if (batal()) throw galat("AbortError", "Dibatalkan.");
                if (!a) { status("cari"); await jeda(120); continue; }
                if (a.jumlah > 1) { status("banyak"); await jeda(200); continue; }
                if (a.tinggi < 0.28) { status("dekat"); await jeda(120); continue; }
                const simpang = Math.abs(a.rasio - 0.5);

                if (tahap === "depan") {
                    if (simpang > 0.08 || a.mulut > 0.2) { status("lurus"); await jeda(80); continue; }
                    if (sampel.length && jarak(sampel[0], a.deskriptor) > 0.45) sampel.length = 0;
                    sampel.push(a.deskriptor);
                    status("sampel", sampel.length);
                    if (sampel.length >= jumlahSampel) {
                        if (!perluTengok) return sampel;
                        tahap = "tengok"; status("tengok");
                    } else {
                        await jeda(400);
                    }
                } else {
                    // Selama menoleh harus tetap orang yang sama
                    if (jarak(sampel[0], a.deskriptor) > 0.62) { tahap = "depan"; sampel.length = 0; tengok = 0; status("ganti"); continue; }
                    if (simpang > 0.14) { if (++tengok >= 2) return sampel; } else { tengok = 0; status("tengok"); }
                }
            }
            throw galat("TimeoutError", tahap === "tengok"
                ? "Gerakan kepala tidak terbaca. Coba lagi dan tengok sedikit ke kiri atau kanan."
                : "Wajah tidak terbaca. Pastikan cukup terang dan menghadap kamera.");
        };

        const TULISAN = {
            muat: "Menyiapkan kamera...",
            cari: "Hadapkan wajah ke kamera",
            banyak: "Terlihat lebih dari satu wajah",
            dekat: "Dekatkan wajah ke kamera",
            lurus: "Lihat lurus ke kamera, mulut tertutup",
            netral: "Lihat lurus ke kamera, mulut tertutup",
            "aksi-kiri": "Tengok ke kiri",
            "aksi-kanan": "Tengok ke kanan",
            "aksi-mulut": "Buka mulut lebar",
            bagus: "Bagus",
            tengok: "Wajah terbaca. Sekarang tengok sedikit ke kiri atau kanan",
            ganti: "Wajah berubah, ulangi dari depan",
            periksa: "Memeriksa...",
        };

        return {
            // Kamera hanya bisa dipakai di HTTPS atau localhost
            dukung: () => !!(navigator.mediaDevices?.getUserMedia && window.isSecureContext),
            aktif: () => simpanan.baca() === "1",
            tandai: (ya) => simpanan.tulis(ya),
            ditunda: () => { try { return localStorage.getItem(KUNCI_NANTI) === "1"; } catch { return false; } },
            tunda: () => { try { localStorage.setItem(KUNCI_NANTI, "1"); } catch {} },
            // "Aktifkan di browser ini" diklik di halaman login: setelah berhasil masuk, langsung ke pemindaian wajah
            minta: () => { try { sessionStorage.setItem("qc_wajah_minta", "1"); } catch {} },
            diminta: () => { try { return sessionStorage.getItem("qc_wajah_minta") === "1"; } catch { return false; } },
            selesaiMinta: () => { try { sessionStorage.removeItem("qc_wajah_minta"); } catch {} },
            // Tanya server apakah browser ini sudah diaktifkan (cookie perangkat), lalu samakan penandanya
            async periksa(url) {
                const hasil = await PasskeyQC.kirim(url);
                simpanan.tulis(!!hasil.aktif);
                return hasil;
            },
            tulisan: (kode, n, dari) => kode === "sampel" ? (dari > 1 ? `Memindai wajah ${n}/${dari}...` : "Wajah terbaca") : (TULISAN[kode] || ""),
            berhenti,

            pesanGalat(e) {
                if (e.name === "NotAllowedError") return "Kamera tidak diizinkan. Izinkan kamera untuk situs ini di pengaturan browser.";
                if (e.name === "NotFoundError" || e.name === "OverconstrainedError") return "Kamera tidak ditemukan di perangkat ini.";
                if (e.name === "NotReadableError") return "Kamera sedang dipakai aplikasi lain.";
                return e.message || "Terjadi kesalahan.";
            },

            // Mendaftarkan wajah di browser ini (harus sudah login)
            async daftar(url, video, nama, opsi = {}) {
                opsi.status?.("muat");
                await Promise.all([muat(), kamera(video)]);
                try {
                    const sampel = await pindai(video, { ...opsi, jumlahSampel: 3 });
                    opsi.status?.("periksa");
                    const hasil = await PasskeyQC.kirim(url, { nama, sampel });
                    simpanan.tulis(true);
                    return hasil;
                } finally { berhenti(video); }
            },

            // Masuk dengan wajah: (1) ciri wajah dari depan dikirim ke server, (2) server yang mengenalinya
            // membalas urutan perintah acak, (3) setelah semua perintah diikuti, server membuka sesi.
            // Tiap urutan yang diminta dihitung sebagai satu percobaan di server, berhasil atau tidak.
            async masuk(url, video, opsi = {}) {
                opsi.status?.("muat");
                await Promise.all([muat(), kamera(video)]);
                try {
                    const [deskriptor] = await pindai(video, { ...opsi, jumlahSampel: 1 });
                    opsi.status?.("periksa");
                    const tantangan = await PasskeyQC.kirim(url.tantangan, { deskriptor });
                    opsi.urutan?.(tantangan.urutan, tantangan.sisa);
                    await ikutiPerintah(video, tantangan.urutan, deskriptor, opsi);
                    opsi.status?.("periksa");
                    return await PasskeyQC.kirim(url.masuk, { kunci: tantangan.kunci, deskriptor });
                } catch (e) {
                    // Server tidak mengenal browser ini lagi, atau menguncinya: jangan nyalakan kamera otomatis lagi
                    if (e.kode === "terkunci" || e.kode === "belum_terdaftar") simpanan.tulis(false);
                    throw e;
                } finally { berhenti(video); }
            },

            // Untuk pengujian
            _dalam: Object.assign(dalam, { muat, kamera, pindai, jarak, gerakan, netral }),
        };
    })();
</script>
