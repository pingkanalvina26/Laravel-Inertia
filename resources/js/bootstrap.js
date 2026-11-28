// Mengimpor Axios untuk mengirim request HTTP dari frontend.
import axios from 'axios';
// Membuat Axios tersedia secara global bagi kode frontend.
window.axios = axios;

// Menandai request sebagai XMLHttpRequest agar Laravel mengembalikan respons yang sesuai.
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
