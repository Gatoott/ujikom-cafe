import { IonIcon, IonLabel, IonRouterOutlet, IonTabBar, IonTabButton, IonTabs } from "@ionic/react";
import {
  homeOutline,
  cartOutline,
  timeOutline,
} from 'ionicons/icons';
import Home from "../pages/Home";
import { Route } from "react-router";
import Keranjang from "../pages/Keranjang";

function Tabs() {
  return (
    <IonTabs>
      <IonRouterOutlet>
        <Route path="/home" element={<Home />} />
        <Route path="/keranjang" element={<Keranjang/>}/>
        <Route path="/riwayat" />
      </IonRouterOutlet>

      <IonTabBar slot="bottom">
        <IonTabButton tab="home" href="/home">
          <IonIcon icon={homeOutline} />
          <IonLabel>Home</IonLabel>
        </IonTabButton>

        <IonTabButton tab="keranjang" href="/keranjang">
          <IonIcon icon={cartOutline} />
          <IonLabel>keranjang</IonLabel>
        </IonTabButton>

        <IonTabButton tab="riwayat" href="/riwayat">
          <IonIcon icon={timeOutline} />
          <IonLabel>riwayat</IonLabel>
        </IonTabButton>
      </IonTabBar>
    </IonTabs>
  );
}

export default Tabs;
