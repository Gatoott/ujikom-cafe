function CardLogin ({mode, setNoHp, setPassword, setKonfirmasi, loginRegis}: any) {
    
    return(
        <div className="p-4 bg-white rounded mt-3 shadow">
            
            <p>Nomor Whatsapp/HP</p>
            <input type="text" className="w-full border-2 p-2 " onChange={(e) => setNoHp(e.target.value)}/>

            <p className="mt-3">Password</p>
            <input type="password" className="w-full border-2 p-2" onChange={(e) => setPassword(e.target.value)}/>

            <div className={`${mode === "daftar" ? "" : "hidden"}`} id="">
                <p className="mt-3">Konfirmasi Password</p>
                <input type="password" className="w-full border-2 p-2" onChange={(e) => setKonfirmasi(e.target.value)}/>
            </div>
            
            <button onClick={loginRegis} className="mt-7 p-3 font-bold border-2 text-center w-full bg-primary cursor-pointer">
            {mode === "masuk" ? "Masuk" : "Daftar"}
            </button>

            <p className={`text-xs mt-2 text-center text-gray-600 ${mode === "masuk" ? "" : "hidden"}`}>Lupa password? Minta kasir untuk reset password anda</p>
        </div>
    )
}

export default CardLogin