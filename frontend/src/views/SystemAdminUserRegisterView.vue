<script setup lang="ts">
/**
 * システム管理者の登録画面
 */
import { ref } from 'vue'

const adminId = ref('')
const name = ref('')
const phone = ref('')
const email = ref('')
const password = ref('')
const checkbox = ref(false)

const required = (v: string) => !!v || '必須項目です'
const emailRule = (v: string) =>
  /.+@.+\..+/.test(v) || 'メール形式が不正です'

// バックエンドAPIにデータをPOST送信
const submit = async () => {
  try{
    const formData = new FormData()

    if(adminId.value === ""|| name.value === "" || phone.value === "" || email.value === ""){
        alert("ID、名前、電話番号、メールアドレスのいずれかが空白です。");
        return;
    }
    formData.append('adminId', adminId.value)
    formData.append('name', name.value)
    formData.append('phone', phone.value)
    formData.append('email', email.value)
    formData.append('password', password.value)
    formData.append('is_admin', checkbox.value ? '1' : '0')

    const response = await fetch('http://localhost:8000/api/adminUserRegister',{
        method:'POST',
        body:formData,
    })
    const data = await response.json()
    alert('成功:'+ data)
  }catch(error){
    alert(error)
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
      v-model="adminId"
      :rules="[required]"
      label="従業員ID"
    />
    <!--上下のスペース-->
    <div class="my-5" />

    <v-text-field variant="outlined"
      v-model="name"
      :rules="[required]"
      label="名前"
    />
    <!--上下のスペース-->
    <div class="my-5" />

    <v-text-field variant="outlined" 
      v-model="phone"
      :rules="[required]"
      label="電話番号"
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

    <!--上下のスペース-->
    <div class="my-5" />
    <v-checkbox
      v-model="checkbox"
      label="管理者"
    />

    <v-btn type="submit">
      submit
    </v-btn>

    <v-btn @click="handleReset">
      clear
    </v-btn>
  </form>
</template>