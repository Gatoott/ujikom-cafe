import type { CapacitorConfig } from '@capacitor/cli';

const config: CapacitorConfig = {
  appId: 'io.ionic.starter',
  appName: 'Cafe Senja',
  webDir: 'dist',

  server: {
    androidScheme: 'http',
  },
};

export default config;