// Vuetifyのデフォルトのスタイリングが適用
import 'vuetify/styles'

// VuetifyのcreateVuetify関数をインポート
import { createVuetify } from 'vuetify'

// Vuetifyのコンポーネントが使用できる
import * as components from 'vuetify/components'

// Vuetifyのディレクティブが使用できる
import * as directives from 'vuetify/directives'
import { createApp } from 'vue'
import App from './App.vue'
import router from './router' // ルーティング機能を追加
import '@mdi/font/css/materialdesignicons.css' // アイコンフォント(MDI)を追加
import { createPinia } from 'pinia' // Piniaを追加

// インポートしたコンポーネントとディレクティブを設定としてVueインスタンスを生成
const vuetify = createVuetify({
    components,
    directives,
})

const pinia = createPinia() // Piniaインスタンスを追加

createApp(App).use(router).use(vuetify).use(pinia).mount('#app'); // ルーティング機能を追加

/*
import './assets/main.css'

import { createApp } from 'vue'
import App from './App.vue'

createApp(App).mount('#app')
*/