function HeaderAuth({desk}: any) {
    return (
        <div className="bg-second h-1/4 w-full text-white flex flex-col">
            <p className="text-primary font-bold text-center text-2xl mt-10">Kedai Kopi Senja</p>
            <p className="text-center text-xs mb-10 ">{desk}</p>
        </div>
    )
}

export default HeaderAuth