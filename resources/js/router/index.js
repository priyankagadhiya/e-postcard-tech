import {createRouter, createWebHistory} from 'vue-router';

//export declare const routes: any[]
const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            redirect: '/front',
        },
        {
            path: '/front',
            name: 'front',
            component: () => import('@/pages/Front.vue')
        },
        {
            path: '/back',
            name: 'back',
            component: () => import('@/pages/Back.vue')
        },
        {
            path: '/shared/:id',
            name: 'shared',
            component: () => import('@/pages/Shared.vue')
        },
    ]
});

export default router;
