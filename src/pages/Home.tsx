
import { useEffect, useState } from 'react';
import { IonPage, IonContent } from '@ionic/react';
import Card from '../components/Card';
import Header from '../components/Header';
import Kategori from '../components/Kategori';
import CartBar from '../components/CartBar';
import { useCart } from '../Contexts/CartContext';
import { useNavigate } from 'react-router';

type Menu = {
  id: number;
  nama_menu: string;
  harga: string;
  is_aktif: number;
  status: string;
  kategori: {
    id: number;
    nama_kategori: string;
  };
};

type ResponseMenu = {
  menu: Menu[];
};

function Home() {
  const token = localStorage.getItem("token")
  const navigate = useNavigate()
  if(!token) {
    navigate('/login')
  }
  const [daftarMenu, setMenu] = useState<Menu[]>([]);
  const [kategoriAktif, setKategoriAktif] = useState('Semua');

  const { keranjang, tambah } = useCart();

  const url = import.meta.env.VITE_API_URL

  const getBarang = async () => {
    try {
      const response = await fetch(`${url}/menu`);

      if (!response.ok) {
        throw new Error('Gagal mengambil data menu');
      }

      const data: ResponseMenu = await response.json();

      setMenu(data.menu);
    } catch (error) {
      console.error(error);
    }
  };

  useEffect(() => {
    getBarang();
  }, []);

  const menuTampil = kategoriAktif === 'Semua' ? daftarMenu : daftarMenu.filter((menu) => menu.kategori?.nama_kategori === kategoriAktif);

  const totalItem = keranjang.reduce(
    (total, item) => total + item.qty,
    0
  );

  const totalHarga = keranjang.reduce(
    (total, item) => total + item.harga * item.qty,
    0
  );

  const total = totalHarga + (0.15 * totalHarga);

  return (
    <IonPage>
      <IonContent>
        <div className="min-h-screen w-full bg-putih-dikit text-black">
          <Header title="Kafe Senja" color="primary" />

          <Kategori
            aktif={kategoriAktif}
            setPilih={setKategoriAktif}
          />

          <div className="grid grid-cols-2 gap-3 p-4 pb-28">
            {menuTampil.map((menu) => (
              <Card
                key={menu.id}
                nama={menu.nama_menu}
                harga={Number(menu.harga)}
                habis={menu.status === "habis"}
                onTambah={() => tambah({
                  id: menu.id,
                  nama: menu.nama_menu,
                  harga: Number(menu.harga),
                  qty: 1,
                })}
              />
            ))}
          </div>
        </div>

        <div slot="fixed" className="bottom-0 left-0 right-0 z-50 w-full">
          <CartBar totalItem={totalItem} totalHarga={total}/>
        </div>
      </IonContent>
    </IonPage>
  );
}

export default Home;
