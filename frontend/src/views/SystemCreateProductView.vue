<script setup lang="ts">
import { ref } from 'vue'

const productDescriptionRules = [
  v => v.length <= 255 || '最大255文字までです。'
]

const productDescription = ref('')
const productName = ref('')
const productPrice = ref(0)
const required = v => !!v || '必須項目です'

const file = ref<File | null>(null) // アップロードするファイルの初期値

const handleSubmit = async()=> {
  
  if(productName.value === ''){
    alert('商品名が空です')
    return
  }

  if(productPrice.value === 0 || productPrice.value < 0){
    alert('商品価格が1円以上を入力してください。')
    return
  }

  try{
    const formData = new FormData()
    formData.append('productName', productName.value)
    formData.append('productPrice', productPrice.value.toString())
    formData.append('image', file.value)
    formData.append('productDescription', productDescription.value)
    
    const response = await fetch('http://localhost:8000/api/productCreate',{
      method:'POST',
      body:formData,
    })

    alert('商品登録完了')

  }catch(error){
    alert(error)
  }
}
</script>

<template>
  <form @submit.prevent="handleSubmit" enctype="multipart/form-data">

    <v-text-field
      variant="outlined"
      v-model="productName"
      :rules="[required]"
      label="商品名(Product Name)"
    ></v-text-field>

    <div class="my-5"></div>

    <v-text-field
      variant="outlined"
      v-model="productPrice"
      :rules="[required]"
      type="number"
      min="0"
      max="110000"
      label="価格(Price)"
    ></v-text-field>

    <div class="my-5"></div>

    <v-file-input
      v-model="file"
      label="画像アップロード"
      variant="outlined"
      accept="image/*"
    ></v-file-input>

    <div class="my-5"></div>

    <v-textarea
      variant="outlined"
      v-model="productDescription"
      :rules="productDescriptionRules"
      label="説明(Description)"
    ></v-textarea>
    <v-btn type="submit">
      submit
    </v-btn>

    <v-btn @click="handleReset">
      clear
    </v-btn>
  </form>
</template>