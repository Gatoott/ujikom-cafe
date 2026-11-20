import { useState } from "react";
import { IonPage, IonContent } from "@ionic/react";
import { useNavigate } from "react-router";
import Header from "../components/Header";
import { useCart } from "../Contexts/CartContext";

function rupiah(angka: number) {
  return "Rp " + angka.toLocaleString("id-ID");
}

function Keranjang() {
  const url = import.meta.env.VITE_API_URL;
  const navigate = useNavigate();
  const { keranjang, ubahQty, kosongkan } = useCart();

  const [noMeja, setNoMeja] = useState<number>();
  const [metode, setMetode] = useState<"qris" | "tunai">();
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  const subtotal = keranjang.reduce((t, item) => t + item.harga * item.qty, 0);

  const jam = new Date().getHours();
  const happyHour = jam >= 14 && jam < 16;

  const diskon = happyHour
    ? keranjang.reduce((t, item) => {
        if (item.kategori === "Minuman") {
          return t + item.harga * item.qty * 0.20;
        }

        return t;
      }, 0)
    : 0;

  const subtotalDiskon = subtotal - diskon;
  const layanan = subtotalDiskon * 0.05;
  const pajak = (subtotalDiskon + layanan) * 0.10;
  const totalAkhir = subtotalDiskon + layanan + pajak;

  async function buatPesanan() {
    setError("");
    setLoading(true);

    try {
      const token = localStorage.getItem("token");

      const res = await fetch(`${url}/pesanan`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({
          no_meja: noMeja,
          metode_bayar: metode,
          items: keranjang.map((item) => ({
            menu_id: item.id,
            jumlah: item.qty,
          })),
        }),
      });

      const result = await res.json();

      if (!res.ok) {
        const pesan = result.errors
          ? (Object.values(result.errors).flat()[0] as string)
          : result.message;
        throw new Error(pesan || "Gagal membuat pesanan");
      }

      kosongkan();
      navigate(`/struk/${result.data.kode_pesanan}`);
    } catch (err) {
      setError(err instanceof Error ? err.message : "Terjadi kesalahan");
    } finally {
      setLoading(false);
    }
  }

  return (
    <IonPage>
      <IonContent>
        <div className="min-h-screen w-full bg-putih-dikit text-black">
          <Header title="Keranjang & Checkout" size="lg" color="white" />

          <div className="p-4 pb-78">
            {keranjang.length === 0 && (
              <p className="text-center text-gray-500 mt-10">
                Keranjang masih kosong
              </p>
            )}

            {keranjang.map((item) => (
              <div key={item.id} className="flex justify-between items-center bg-white rounded-xl shadow p-3 mb-3">
                <div>
                  <p className="font-bold text-sm">{item.nama}</p>
                  <p className="text-sm text-gray-600">{rupiah(item.harga * item.qty)}</p>
                </div>

                <div className="flex items-center gap-3 bg-gray-100 rounded-full px-1">
                  <button className="w-8 h-8 font-bold text-lg" onClick={() => ubahQty(item.id, -1)}>
                    -
                  </button>
                  <span className="font-bold">{item.qty}</span>
                  <button  className="w-8 h-8 font-bold text-lg" onClick={() => ubahQty(item.id, 1)}>
                    +
                  </button>
                </div>
              </div>
            ))}

            {keranjang.length > 0 && (
              <div>
                <p className="mt-5 mb-2 text-xs font-bold">NOMOR MEJA</p>
                <select value={noMeja} onChange={(e) => setNoMeja(Number(e.target.value))} className="w-full bg-white rounded-xl shadow p-3 font-bold">
                  <option selected value="" disabled>Pilih nomor meja</option>
                  {[1, 2, 3, 4, 5, 6, 7, 8, 9, 10].map((i) => (
                    <option key={i} value={i}>
                      Meja {i}
                    </option>
                  ))}
                </select>

                <p className="mt-5 text-xs font-bold">METODE PEMBAYARAN</p>

               <label className={`flex items-center gap-3 p-3 mb-3 bg-white rounded-xl shadow border-2 cursor-pointer ${metode === "qris" ? "border-primary" : "border-transparent"}`}>
                    <input
                        type="radio"
                        name="metode"
                        value="qris"
                        checked={metode === "qris"}
                        onChange={() => setMetode("qris")}
                        className="w-5 h-5 accent-primary shrink-0"
                    />
                    <div>
                        <p className="font-bold text-sm">QRIS</p>
                        <p className="text-xs text-gray-600">Scan kode QRIS yang tersedia di kasir </p>
                    </div>
                </label>

                <label className={`flex items-center gap-3 p-3 bg-white rounded-xl shadow border-2 cursor-pointer ${metode === "tunai" ? "border-primary" : "border-transparent"}`}>
                    <input
                        type="radio"
                        name="metode"
                        value="tunai"
                        checked={metode === "tunai"}
                        onChange={() => setMetode("tunai")}
                        className="w-5 h-5 accent-primary shrink-0"
                    />
                    <div>
                        <p className="font-bold text-sm">Tunai / Cash di Kasir</p>
                        <p className="text-xs text-gray-600">Pembayaran tunai langsung di kasir</p>
                    </div>
                </label>
              </div>
            )}
          </div>
        </div>

        {keranjang.length > 0 && (
          <div slot="fixed" className="bottom-0 left-0 right-0 z-50 w-full p-3 bg-white shadow-lg text-black">
            <div className="border-b pb-2">
                <div className="flex justify-between">
                    <span className="text-gray-600">Subtotal</span>
                    <span>{rupiah(subtotal)}</span>
                </div>
                {diskon > 0 && (
                  <>
                    <div className="flex justify-between mt-1 text-green-600">
                      <span>Diskon Happy Hour (20%)</span>
                      <span>- {rupiah(diskon)}</span>
                    </div>

                    <div className="flex justify-between mt-1">
                      <span className="text-gray-600">Subtotal Setelah Diskon</span>
                      <span>{rupiah(subtotalDiskon)}</span>
                    </div>
                  </>
                )}
                <div className="flex justify-between mt-1">
                    <span className="text-gray-600">Layanan (5%)</span>
                    <span>{rupiah(layanan)}</span>
                </div>
                <div className="flex justify-between mt-1">
                    <span className="text-gray-600">Pajak (10%)</span>
                    <span>{rupiah(pajak)}</span>
                </div>
            </div>

            <div className="flex justify-between items-center py-3">
              <span className="font-bold">TOTAL AKHIR</span>
              <span className="font-bold text-lg">{rupiah(totalAkhir)}</span>
            </div>
                {error && <p className="text-red-500 text-sm">{error}</p>}

            <button onClick={buatPesanan} disabled={loading} className="w-full p-3 font-bold rounded-xl bg-primary disabled:opacity-50">
                {loading ? "Memproses..." : "Buat Pesanan & Bayar"}
                </button>
          </div>
        )}
      </IonContent>
    </IonPage>
  );
}

export default Keranjang;