<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth' //PiniaモジュールAuth関数を追加

const router = useRouter()

const email = ref('')
const password = ref('')

// バリデーションチェック
const required = (v: string)=>!!v || '必須項目です'
const submit = async()=>{
    try{
        const formData = new FormData()
        
        if(email.value === '' || password.value === ''){
            alert('メールアドレスもしくはパスワードが空です')
            return
        }

        formData.append('email', email.value)
        formData.append('password', password.value)

        await fetch('http://localhost:8000/sanctum/csrf-cookie', {
            credentials: 'include'
        })

        const response = await fetch('http://localhost:8000/api/generalUserLogin',{
            method:'POST',
            body:formData,
            credentials: 'include' // ★これ必須
        })
        const data = await response.json()
        console.log('ログイン成功: ', data.data)
        if(data.status !== 201){
            alert('ログイン失敗')
            return
        }
        // ローカルストレージへ保存
        //localStorage.setItem('token', data.token)
        
        // useAuthStoreインスタンスを定義する
        const auth = useAuthStore()
        // ログイン成功後
        auth.login(data.token)
        // 商品画面へ遷移
        router.push('/products')
    }catch(error){
        console.log('エラー');
    }
}
const handleReset = ()=>{
    email.value = ''
    password.value = ''
}

</script>
<template>
    <form @submit.prevent="submit">
        <!--メールアドレス-->
        <v-text-field variant="outlined"
            v-model="email"
            :rules="[required]"
            label="メールアドレス"
        >
        </v-text-field>
        <!--上限の間隔-->
        <div class="my-5" />
        <!--パスワード-->
        <v-text-field variant="outlined"
            v-model="password"
            :rules="[required]"
            type="password"
            label="パスワード"
        ></v-text-field>
        <v-btn type="submit">
            ログイン
        </v-btn>
        <v-btn @click="handleReset">
            クリア
        </v-btn>
    </form>
</template>