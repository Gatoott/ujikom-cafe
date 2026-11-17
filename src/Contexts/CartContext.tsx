import { createContext, useContext, useState, type ReactNode } from 'react';

export type ItemKeranjang = {
  id: number;
  nama: string;
  harga: number;
  qty: number;
};

type CartContextType = {
  keranjang: ItemKeranjang[];
  tambah: (item: ItemKeranjang) => void;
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

  return (
    <CartContext.Provider value={{ keranjang, tambah }}>
      {children}
    </CartContext.Provider>
  );
}

export function useCart() {
  const ctx = useContext(CartContext);
  if (!ctx) throw new Error('useCart harus dipakai di dalam CartProvider');
  return ctx;
}