<script setup lang="ts">
import { onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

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
    // ログインが確認されたら
    alert('ログイン出来ている')
})
</script>
<template>
    <div>Product</div>
</template>