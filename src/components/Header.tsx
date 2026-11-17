import { IonHeader, IonTitle, IonToolbar } from "@ionic/react";

function Header({title, color, size}: any) {
    return(
        <IonHeader>
                <IonToolbar>
                    <div className="flex px-4">
                        <IonTitle className={`font-bold text-${size} text-${color}`}>{title}</IonTitle>
                        <button className="border-2 border-red-600 p-1 cursor-pointer text-red-600 font-bold">LOGOUT</button>
                    </div>
                </IonToolbar>
            </IonHeader>
    );
}

export default Header