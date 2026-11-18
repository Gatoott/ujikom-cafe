import { useState } from "react";
import { IonPage, IonContent, useIonViewWillEnter } from "@ionic/react";
import { useNavigate } from "react-router";
import Header from "../components/Header";

type Pesanan = {
  id: number;
  kode_pesanan: string;
  no_meja: number;
  status: string;
  total_akhir: string;
  created_at: string;
};

const warnaStatus: Record<string, { teks: string; titik: string; label: string }> = {
  baru: { teks: "text-orange-500", titik: "bg-orange-500", label: "Baru" },
  selesai: { teks: "text-green-600", titik: "bg-green-600", label: "Selesai" },
  dibatalkan: { teks: "text-red-500", titik: "bg-red-500", label: "Dibatalkan" },
};

function rupiah(angka: number) {
  return "Rp " + angka.toLocaleString("id-ID");
}

function formatTanggal(tanggal: string) {
  const d = new Date(tanggal);
  const sekarang = new Date();

  const jam = d.toLocaleTimeString("id-ID", {
    hour: "2-digit",
    minute: "2-digit",
    hour12: false,
  }).replace(".", ":");

  if (d.toDateString() === sekarang.toDateString()) {
    return `Hari ini, ${jam} WIB`;
  }

  const tgl = d.toLocaleDateString("id-ID", {
    day: "2-digit",
    month: "short",
    year: "numeric",
  });

  return `${tgl}, ${jam} WIB`;
}

function Riwayat() {
  const url = import.meta.env.VITE_API_URL;
  const navigate = useNavigate();

  const [daftarPesanan, setDaftarPesanan] = useState<Pesanan[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  async function getRiwayat() {
    setError("");

    try {
      const token = localStorage.getItem("token");

      const res = await fetch(`${url}/riwayat`, {
        headers: {
          Accept: "application/json",
          Authorization: `Bearer ${token}`,
        },
      });

      const result = await res.json();

      if (!res.ok) {
        throw new Error(result.message || "Gagal mengambil riwayat");
      }

      setDaftarPesanan(result.pesanan);
    } catch (err) {
      setError(err instanceof Error ? err.message : "Terjadi kesalahan");
    } finally {
      setLoading(false);
    }
  }

  useIonViewWillEnter(() => {
    getRiwayat();
  });

  return (
    <IonPage>
      <IonContent>
        <div className="min-h-screen w-full bg-putih-dikit text-black">
          <Header title="Riwayat Pesanan Anda" size="lg" color="white" />

          <div className="p-4 pb-28">
            {loading && (
              <p className="text-center text-gray-500 mt-10">Memuat...</p>
            )}

            {error && <p className="text-red-500 text-sm text-center mt-10">{error}</p>}

            {!loading && !error && daftarPesanan.length === 0 && (
              <p className="text-center text-gray-500 mt-10">
                Belum ada pesanan
              </p>
            )}

            {daftarPesanan.map((pesanan) => {
              const status = warnaStatus[pesanan.status] ?? {
                teks: "text-gray-500",
                titik: "bg-gray-500",
                label: pesanan.status,
              };

              return (
                <div key={pesanan.id} className="bg-white rounded-xl shadow p-4 mb-3">
                  <div className="flex justify-between items-start">
                    <p className="font-bold text-lg">#{pesanan.kode_pesanan}</p>

                    <span className={`flex items-center gap-1.5 text-sm font-bold ${status.teks}`}>
                      <span className={`w-2 h-2 rounded-full ${status.titik}`} />
                      {status.label}
                    </span>
                  </div>

                  <p className="text-xs text-gray-600 mt-1">
                    {formatTanggal(pesanan.created_at)} - Meja {String(pesanan.no_meja).padStart(2, "0")}
                  </p>

                  <div className="flex justify-between items-center mt-4">
                    <p className="font-bold">{rupiah(Number(pesanan.total_akhir))}</p>

                    <button onClick={() => navigate(`/struk/${pesanan.kode_pesanan}`)} className="text-sm font-bold">
                      Lihat Struk 
                    </button>
                  </div>
                </div>
              );
            })}
          </div>
        </div>
      </IonContent>
    </IonPage>
  );
}

export default Riwayat;