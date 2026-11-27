/* js/app.js - Entry point modular. Tiap init hanya aktif jika elemen halamannya ada. */
import { initTheme } from './theme.js';
import { initLogin, initRegister, initLogout } from './auth.js';
import { initSaran } from './saran.js';
import { initGuru } from './guru.js';
import { initSiswa } from './siswa.js';

initTheme();
initLogin();
initRegister();
initLogout();
initSaran();
initGuru();
initSiswa();