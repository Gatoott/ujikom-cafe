import { createContext, useContext, useState, type ReactNode } from 'react';

export type ItemKeranjang = {
  id: number;
  nama: string;
  harga: number;
  kategori: string;
  qty: number;
};

type CartContextType = {
  keranjang: ItemKeranjang[];
  tambah: (item: ItemKeranjang) => void;
  ubahQty: (id: number, perubahan: number) => void;
  kosongkan: () => void;
};

const CartContext = createContext<CartContextType | null>(null);

export function CartProvider({ children }: { children: ReactNode }) {
  const [keranjang, setKeranjang] = useState<ItemKeranjang[]>([]);

  function tambah(item: ItemKeranjang) {
    const sudahAda = keranjang.find((data) => data.id === item.id);

    if (sudahAda) {
      setKeranjang(
        keranjang.map((data) =>
          data.id === item.id ? { ...data, qty: data.qty + 1 } : data
        )
      );
    } else {
      setKeranjang([...keranjang, item]);
    }
  }

  function ubahQty(id: number, perubahan: number) {
    setKeranjang(
      keranjang
        .map((data) =>
          data.id === id ? { ...data, qty: data.qty + perubahan } : data
        )
        .filter((data) => data.qty > 0)
    );
  }

  function kosongkan() {
    setKeranjang([]);
  }

  return (
    <CartContext.Provider value={{ keranjang, tambah, ubahQty, kosongkan }}>
      {children}
    </CartContext.Provider>
  );
}

export function useCart() {
  const ctx = useContext(CartContext);
  if (!ctx) throw new Error('useCart harus dipakai di dalam CartProvider');
  return ctx;
}