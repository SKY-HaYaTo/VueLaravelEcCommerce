<script setup lang="ts">
/**
 * 一般消費者の登録画面
 */
import { ref } from 'vue'
import { useRouter } from 'vue-router'

// ページ遷移のルーティング定義
const router = useRouter()

const name = ref<string>('')
const phone = ref<string>('')
const email = ref<string>('')
const password = ref<string>('')
const checkbox = ref<boolean>(false)

const required = (v: string) => !!v || '必須項目です'
const emailRule = (v: string) =>
  /.+@.+\..+/.test(v) || 'メール形式が不正です'

// バックエンドAPIにデータをPOST送信
const submit = async () => {
  try{
    const formData = new FormData()

    if(name.value === "" || email.value === ""){
        alert("名前、電話番号、メールアドレスのいずれかが空白です。");
        return;
    }

    formData.append('name', name.value)
    //formData.append('phone', phone.value)
    formData.append('email', email.value)
    formData.append('password', password.value)
    //formData.append('is_admin', checkbox.value ? '1' : '0')

    const response = await fetch('http://localhost:8000/api/generalUserRegister',{
        method:'POST',
        body:formData,
    })
    const data = await response.json()
    alert('成功:', data.data.generalUser.name)
    console.log('成功:', data)
    // 商品リスト一覧に戻る
    router.push('/products')
  }catch(error){
    console.log(error)
  }
}

const handleReset = () => {
  name.value = ''
  phone.value = ''
  email.value = ''
  checkbox.value = false
}

</script>

<template>
  <form @submit.prevent="submit">
    <v-text-field variant="outlined"
      v-model="name"
      :rules="[required]"
      label="名前"
    />

    <!--上下のスペース-->
    <div class="my-5" />
    <v-text-field variant="outlined" 
      v-model="email"
      :rules="[required, emailRule]"
      label="メールアドレス"
    />

    <!--上下のスペース-->
    <v-text-field variant="outlined" 
      v-model="password"
      :rules="[required]"
      type="password"
      label="パスワード"
    />
    
    <v-btn type="submit">
      submit
    </v-btn>

    <v-btn @click="handleReset">
      clear
    </v-btn>
  </form>
</template>