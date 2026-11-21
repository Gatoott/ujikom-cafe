import { IonHeader, IonTitle, IonToolbar, useIonRouter } from "@ionic/react";
import { useNavigate } from "react-router";

function Header({title, color, size}: any) {
    const url = import.meta.env.VITE_API_URL
    const router = useIonRouter();
    const token = localStorage.getItem('token')

    async function logout() {
        try {
            await fetch(`${url}/logout`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    Authorization: `Bearer ${token}`,
                },
            });
        } finally {
            localStorage.removeItem("token");
            localStorage.removeItem("is_password_sementara");  

            router.navigateRoot("/login");
        }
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