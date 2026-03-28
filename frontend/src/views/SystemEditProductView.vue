<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'

const route = useRoute()   // 現在のURL情報を取得
const router = useRouter()

// 商品データ
const product = ref({
  id: 0,
  name: '',
  price: 0,
  image: null as File | null,
  description: ''
})

//アップロードする画像の初期化
const file = ref<File | null>(null)

// ローディング状態（任意）
const loading = ref(false)

// 商品取得
const fetchProduct = async () => {
  const id = route.params.id

  if (!id) {
    console.error('IDが取得できません')
    return
  }

  try {
    loading.value = true

    const response = await fetch(
      `http://localhost:8000/api/product/${id}`
    )

    if (!response.ok) {
      throw new Error('取得失敗')
    }

    const json = await response.json()
    product.value = json.data

  } catch (error) {
    console.error('商品取得エラー:', error)
  } finally {
    loading.value = false
  }
}

// 初回表示
onMounted(fetchProduct)

// URLのIDが変わったとき再描画する
watch(
  () => route.params.id,
  fetchProduct
)

const handleSubmit = async()=>{
  
  if(product.value.name === "" || product.value.price === 0){
    // 商品名、価格が空文字の場合はアラートを表示して以降の処理をしない
    alert(product.value.name + '商品名もしくは価格が空文字です。')
    return
  }
  try{
    const formData = new FormData()
    formData.append('id', String(product.value.id))
    formData.append('name', product.value.name)
    formData.append('price', String(product.value.price))
    formData.append('image', product.value.image as any)
    formData.append('uploadImage',file.value as any)
    formData.append('description', product.value.description)
    const response = await fetch('http://localhost:8000/api/productEdit',{
      method:'POST',
      body:formData
    })
    const data = await response.json()
    alert(data.data.name + 'の更新完了しました。')
    // 商品一覧ページに戻る
    router.push('/systemAllReadProducts')
  }catch(error){
    alert(error)
  }
}
</script>

<template>
  <form @submit.prevent="handleSubmit" enctype="multipart/form-data">
    <h2>商品編集</h2>

    <!-- ローディング -->
    <div v-if="loading">読み込み中...</div>

    <!-- フォーム -->
    <div v-else>
      <v-text-field
        v-model="product.name"
        label="商品名"
      />

      <v-text-field
        v-model="product.price"
        label="価格"
        type="number"
      />
      <v-img
        v-if="product.image"
        :src="`http://localhost:8000/storage/${product.image}`"
        max-width="80"
      />
      <v-file-input
        v-model="file"
        label="画像アップロード"
        variant="outlined"
        accept="image/*"
      ></v-file-input>
      <v-textarea
        v-model="product.description"
        label="説明"
      />
      <v-btn type="submit" color="blue">
        更新
      </v-btn>
      <v-btn  @click="router.push('/systemAllReadProducts')">
        戻る
      </v-btn>
    </div>
  </form>
</template>