import { useEffect, useState } from "react";
import { IonPage, IonContent } from "@ionic/react";
import { useNavigate, useParams } from "react-router";
import Header from "../components/Header";

type Detail = {
  id: number;
  jumlah: number;
  menu_id: number;
  harga_satuan: string;
  subtotal: string;
  menu?: {
    nama_menu: string;
  };
};

type Pesanan = {
  id: number;
  kode_pesanan: string;
  no_meja: number;
  metode_bayar: string;
  status: string;
  created_at: string;
  subtotal: string;
  biaya_service: string;
  pajak: string;
  total_akhir: string;
  details: Detail[];
};

const warnaStatus: Record<string, { teks: string; label: string }> = {
  baru: { teks: "text-orange-500", label: "Baru" },
  selesai: { teks: "text-green-600", label: "Selesai" },
  dibatalkan: { teks: "text-red-500", label: "Dibatalkan" },
};

function rupiah(angka: number) {
  return "Rp " + angka.toLocaleString("id-ID");
}

function formatTanggal(tanggal: string) {
  const d = new Date(tanggal);
  const sekarang = new Date();

  const jam = d
    .toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit", hour12: false })
    .replace(".", ":");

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

function Struk() {
  const url = import.meta.env.VITE_API_URL;
  const navigate = useNavigate();
  const { kode } = useParams();

  const [pesanan, setPesanan] = useState<Pesanan | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    async function getStruk() {
      setLoading(true);
      setError("");

      try {
        const token = localStorage.getItem("token");

        const res = await fetch(`${url}/struk/${kode}`, {
          headers: {
            Accept: "application/json",
            Authorization: `Bearer ${token}`,
          },
        });

        const result = await res.json();

        if (!res.ok) {
          throw new Error(result.message || "Gagal mengambil struk");
        }

        setPesanan(result.pesanan);
      } catch (err) {
        setError(err instanceof Error ? err.message : "Terjadi kesalahan");
      } finally {
        setLoading(false);
      }
    }

    getStruk();
  }, []);

  const status = pesanan
    ? warnaStatus[pesanan.status] ?? { teks: "text-gray-500", label: pesanan.status }
    : null;

  const layananPb1 = pesanan
    ? Number(pesanan.biaya_service) + Number(pesanan.pajak)
    : 0;

  return (
    <IonPage>
      <IonContent>
        <div className="min-h-screen w-full bg-putih-dikit text-black">
          <Header title="Struk Pesanan" size="lg" color="white" />

          <div className="p-4 pb-28">
            {loading && <p className="text-center text-gray-500 mt-10">Memuat...</p>}

            {error && <p className="text-red-500 text-sm text-center mt-10">{error}</p>}

            {pesanan && status && (
              <>
                {/* KODE PESANAN */}
                <div className="bg-second rounded-xl shadow p-5 text-center text-white">
                  <p className="text-xs font-bold">KODE PESANAN ANDA</p>
                  <p className="text-primary text-4xl font-bold mt-2">
                    #{pesanan.kode_pesanan}
                  </p>
                </div>

                {/* DETAIL */}
                <div className="bg-white rounded-xl shadow p-4 mt-4">
                  <p className={`font-bold text-sm ${status.teks}`}>
                    Status: {status.label}
                  </p>
                  <p className="text-xs text-gray-600 mt-1 capitalize">
                    Meja {String(pesanan.no_meja).padStart(2, "0")} • Metode:{" "}
                    {pesanan.metode_bayar === "qris" ? "QRIS" : "Tunai"} •{" "}
                    {formatTanggal(pesanan.created_at)}
                  </p>

                  <div className="border-t mt-3 pt-3">
                    {pesanan.details.map((item) => (
                      <div key={item.id} className="flex justify-between text-sm mb-1">
                        <span>
                          {item.jumlah}x {item.menu.nama_menu}
                        </span>
                        <span>{rupiah(Number(item.subtotal))}</span>
                      </div>
                    ))}
                  </div>

                  <div className="border-t mt-3 pt-3 text-sm">
                    <div className="flex justify-between">
                      <span className="text-gray-600">Subtotal</span>
                      <span>{rupiah(Number(pesanan.subtotal))}</span>
                    </div>
                    <div className="flex justify-between mt-1">
                      <span className="text-gray-600">Layanan (5%) + PB1 (10%)</span>
                      <span>{rupiah(layananPb1)}</span>
                    </div>
                  </div>

                  <div className="flex justify-between items-center border-t-2 border-black mt-3 pt-3">
                    <span className="font-bold">TOTAL BAYAR</span>
                    <span className="font-bold text-lg">
                      {rupiah(Number(pesanan.total_akhir))}
                    </span>
                  </div>

                  <button
                    onClick={() => navigate("/home")}
                    className="w-full mt-5 p-3 rounded-xl bg-second text-primary font-bold"
                  >
                    Kembali ke Menu Utama
                  </button>
                </div>
              </>
            )}
          </div>
        </div>
      </IonContent>
    </IonPage>
  );
}

export default Struk;