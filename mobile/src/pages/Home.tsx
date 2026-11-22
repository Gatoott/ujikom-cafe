
import { useEffect, useState } from 'react';
import { IonPage, IonContent, useIonViewWillEnter } from '@ionic/react';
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

  useIonViewWillEnter(() => {
    getBarang();
  });

  const menuTampil = kategoriAktif === 'Semua' ? daftarMenu : daftarMenu.filter((menu) => menu.kategori?.nama_kategori === kategoriAktif);

  const totalItem = keranjang.reduce(
    (total, item) => total + item.qty,
    0
  );

  const totalHarga = keranjang.reduce(
  (total, item) => total + item.harga * item.qty,
  0
);

  const sekarang = new Date();
  const jam = sekarang.getHours();

  const happyHour = jam >= 14 && jam < 16;

  const diskon = happyHour
    ? keranjang.reduce((total, item) => {
        if (item.kategori === 'Minuman') {
          return total + (item.harga * item.qty * 0.20);
        }

        return total;
      }, 0)
    : 0;

  const subtotalDiskon = totalHarga - diskon;
  const service = subtotalDiskon * 0.05;
  const pajak = (subtotalDiskon + service) * 0.10;

  const total = subtotalDiskon + service + pajak;

  return (
    <IonPage>
      <IonContent>
        <div className="min-h-screen w-full bg-putih-dikit text-black">
          <Header title="Kedai Kopi Senja" color="primary" />

          <Kategori
            aktif={kategoriAktif}
            setPilih={setKategoriAktif}
          />

          <div className="grid grid-cols-2 gap-3 p-4 pb-28">
            {menuTampil.map((menu) => (
              <Card
                key={menu.id}
                nama={menu.nama_menu}
                kategori={menu.kategori.nama_kategori}
                harga={Number(menu.harga)}
                habis={menu.status === "habis"}
                onTambah={() => tambah({
                  id: menu.id,
                  nama: menu.nama_menu,
                  harga: Number(menu.harga),
                  kategori: menu.kategori.nama_kategori,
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
