import { IonApp, IonRouterOutlet, setupIonicReact } from '@ionic/react';
import { IonReactRouter } from '@ionic/react-router';
import { Navigate, Route } from 'react-router-dom';


/* Core CSS required for Ionic components to work properly */
import '@ionic/react/css/core.css';

/* Basic CSS for apps built with Ionic */
// import '@ionic/react/css/normalize.css';
// import '@ionic/react/css/structure.css';
// import '@ionic/react/css/typography.css';

/* Optional CSS utils that can be commented out */
import '@ionic/react/css/padding.css';
import '@ionic/react/css/float-elements.css';
import '@ionic/react/css/text-alignment.css';
import '@ionic/react/css/text-transformation.css';
import '@ionic/react/css/flex-utils.css';
import '@ionic/react/css/display.css';

/**
 * Ionic Dark Mode
 * -----------------------------------------------------
 * For more info, please see:
 * https://ionicframework.com/docs/theming/dark-mode
 */

/* import '@ionic/react/css/palettes/dark.always.css'; */
/* import '@ionic/react/css/palettes/dark.class.css'; */
import '@ionic/react/css/palettes/dark.system.css';

/* Theme variables */
import './theme/variables.css';
import './tailwind.css';
import Tabs from './components/Tabs';
import { CartProvider } from './Contexts/CartContext';
import Login from './pages/Auth/Login';
import GantiPassword from './pages/Auth/GantiPassword';
import ProtectedRoute from './components/ProtectedRoute';

setupIonicReact();

const App: React.FC = () => (
  <CartProvider>
    <IonApp>
      <IonReactRouter>
        <IonRouterOutlet>
            <Route 
                path="/" 
                element={
                    <Navigate to={localStorage.getItem('token') ? "/home" : "/login"} replace />
                } 
            />
            <Route path="/login" element={<Login />} />

            <Route path="/ganti-password" element={<GantiPassword />} />

            <Route
                path="/*"
                element={
                    <ProtectedRoute>
                        <Tabs />
                    </ProtectedRoute>
                }
            />
        </IonRouterOutlet>
      </IonReactRouter>
    </IonApp>
  </CartProvider>
);

export default App;
