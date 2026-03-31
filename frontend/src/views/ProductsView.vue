<script setup lang="ts">
import { ref } from 'vue'
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

// 商品の型を定義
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
const fetchProducts = async()=> {
    try{
        const response = await fetch('http://localhost:8000/api/productAllRead',{
            method:'GET'
        })
        const json = await response.json()
        products.value = json.data
    }catch(error){
        alert('商品を取得できませんでした。管理者に連絡してください。')
    }
}

onMounted(async ()=>{
    const response = await fetch('http://localhost:8000/api/me',{
        headers: {
            Authorization: `Bearer ${localStorage.getItem('token')}`
        }
    })
    if(!response.ok){
        alert('ログインが確認できませんでしたので、ログイン画面に戻ります')
        // 未ログインならログイン画面へ
        router.push('/login')
        return
    }

    const data = await response.json();
    if(!data.user){
        alert('ユーザーが存在しませんので、ログイン画面へ遷移します。')
        router.push('/login')
    }
    // 商品取得APIをマウントする
    fetchProducts()
})
</script>
<template>
    <v-table height="300px" fixed-header>
        <thead>
            <tr>
                <th class="text-left" style="display:hidden">商品ID</th>
                <th class="text-left">商品名</th>
                <th class="text-left">価格</th>
                <th class="text-left">画像</th>
                <th class="text-left">説明</th>
                <th class="text-left">詳細</th>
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
                    :to="`/productDetail/${product.id}`"
                    >
                    詳細
                </v-btn>
                </td>
            </tr>
        </tbody>
    </v-table>
</template>