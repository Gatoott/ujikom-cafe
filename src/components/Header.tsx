import { IonHeader, IonTitle, IonToolbar } from "@ionic/react";
import { useNavigate } from "react-router";

function Header({title, color, size}: any) {
    const url = import.meta.env.VITE_API_URL
    const navigate = useNavigate()
    const token = localStorage.getItem('token')

    async function logout() {
        const res = await fetch(`${url}/logout`, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                Authorization: `Bearer ${token}`,
            },
        });

        localStorage.removeItem('token');
        navigate('/login')
    }
    return(
        <IonHeader className="sticky top-0 z-50">
            <IonToolbar>
                <div className="flex px-4">
                    <IonTitle className={`font-bold text-${size} text-${color}`}>{title}</IonTitle>
                    <button onClick={logout} className="border-2 border-red-600 p-1 cursor-pointer text-red-600 font-bold">LOGOUT</button>
                </div>
            </IonToolbar>
        </IonHeader>
    );
}

export default Header