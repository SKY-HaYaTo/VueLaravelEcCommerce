<script setup lang="ts">
import { ref, onMounted } from 'vue'

type Product = {
  id: number
  name: string
  price: number
  image: string | null
  description: string
}

// 商品リスト（配列）
const products = ref<Product[]>([])

// APIから取得
const fetchProducts = async () => {
  try {
    const response = await fetch('http://localhost:8000/api/productAllRead')
    const json = await response.json()

    // Laravelのレスポンス構造に合わせる
    products.value = json.data
    
  } catch (error) {
    console.error('取得失敗:', error)
  }
}

// 初期表示時に実行
onMounted(() => {
  fetchProducts()
})
</script>

<template>
  <v-table height="300px" fixed-header>
    <thead>
      <tr>
        <th class="text-left">商品ID</th>
        <th class="text-left">商品名</th>
        <th class="text-left">価格</th>
        <th class="text-left">画像</th>
        <th class="text-left">説明</th>
        <th class="text-left">編集</th>
        <th class="text-left">削除</th>
      </tr>
    </thead>

    <tbody>
      <tr v-for="product in products" :key="product.id">
        <td>{{ product.id }}</td>
        <td>{{ product.name }}</td>
        <td>{{ product.price }}</td>

        <td>
          <v-img
            v-if="product.image"
            :src="`http://localhost:8000/storage/${product.image}`"
            max-width="80"
          />
        </td>

        <td>{{ product.description }}</td>

        <td>
          <v-btn 
            color="primary" 
            size="small"
            :to="`/systemEditProduct/${product.id}`"
            >
            編集
          </v-btn>
        </td>

        <td>
          <v-btn color="error" size="small">削除</v-btn>
        </td>
      </tr>
    </tbody>
  </v-table>
</template>