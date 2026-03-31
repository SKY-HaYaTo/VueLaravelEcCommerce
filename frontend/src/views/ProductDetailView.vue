<script setup lang="ts">
import { onMounted, ref, watch } from 'vue'
import { useRoute ,useRouter } from 'vue-router'

const route = useRoute() //現在のURL情報を取得
const router = useRouter() //ルーティング設定

//　商品データ
const product = ref({
    id: 0,
    name: '',
    price: 0,
    image: null as File | null,
    description: ''
})

const quantity = ref(1) // ← これを別にする

// ローディング状態（任意）
const loading = ref(false)

// 商品取得
const fetchProduct = async ()=> {
    const id = route.params.id
    if(!id){
        alert('商品IDを取得できませんでした。')
        return
    }
    try{
        loading.value = true
        const response = await fetch(`http://localhost:8000/api/product/${id}`)
        
        if(!response.ok){
            alert('対象の商品を取得できませんでした。')
        }
        const json = await response.json()
        product.value = json.data
    }catch(error){
        alert('商品取得時にエラーが発生しました。')
    }finally{
        loading.value = false
    }
}

// 初回表示
onMounted(
    async ()=> {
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
        fetchProduct()
    }
)

// URLのIDが変わったとき再描画する
watch(
    ()=>route.params.id,
    fetchProduct
)

const handleSubmit = async ()=> {
    try{
        const response = await fetch(`http://localhost:8000/storage/${product.id}`,{ method:'GET' })
    }catch(error){
        console.log(error)
    }
}

const backToProducts = ()=>{
    router.push('/products')
}

</script>
<template>
    <form @submit.prevent="handleSubmit" enctype="multipart/form-data">
        <v-card class="mx-auto" max-width="400">
            <!-- ローディング -->
            <div v-if="loading">読み込み中...</div>
            <!-- フォーム -->
            <div v-else>
                <v-card-text>
                    <div>
                        <p class="text-center"><b>商品名:</b></p>
                        <p class="text-center"> {{ product.name }}</p>
                    </div>
                </v-card-text>
                <v-img
                    class="align-end text-white"
                    height="200"
                    :src="`http://localhost:8000/storage/${product.image}`"
                    cover
                ></v-img>
                <v-card-text>
                    <div>
                        <p class="text-center"><b>価格: </b></p>
                        <p class="text-center">¥{{ product.price }}</p>
                    </div>
                </v-card-text>
                <v-card-text>
                    <div>
                        <p class="text-center"><b>説明: </b></p>
                        <p class="text-center">{{ product.description }}</p>
                    </div>
                </v-card-text>
                <v-text-field
                    v-model="quantity"
                    label="個数(Quantity)"
                    min="1"
                    max="20"
                    type="number"
                />
                <div class="d-flex justify-space-between flex-row">
                    <v-btn type="submit" color="blue" value="justify" class="text-wrap">
                        カートに入れる<br/>
                        Add To Cart
                    </v-btn>
                    <v-btn
                        type="button"
                        color="green"
                        @click="backToProducts"
                        value="justify"
                        class="text-wrap"
                        >
                        戻る<br/>Back To Page
                    </v-btn>
                </div>
            </div>
        </v-card>
    </form>
</template>