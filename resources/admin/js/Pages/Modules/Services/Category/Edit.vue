<template>
    <el-form label-position="top">
        <el-row :gutter="20">
            <el-col :xs="24" :lg="16" :xl="18">
                <el-card header="Основное">
                    <form-item label="Название" :errors="errors['name']">
                        <el-input v-model="categoryServiceValue.name" :clearable="true"/>
                    </form-item>
                    <form-item label="Описание" :errors="errors['description']">
                        <v-editor v-model="categoryServiceValue.description"/>
                    </form-item>
                </el-card>
            </el-col>
            <el-col :xs="24" :lg="8" :xl="6">
                <div class="position-sticky-left-bar flex lg:flex-col-reverse">
                    <div class="">
                        <el-card header="Дополнительно" class="mb-3">
                            <form-item label="Алиас" :errors="errors['alias']">
                                <form-alias v-model="categoryServiceValue.alias" :title="categoryServiceValue.name"
                                            :in-real-time="aliasInRealTimeUpdate"/>
                            </form-item>
                            <form-item label="Порядок сортировки" :errors="errors['sort']">
                                <el-input-number v-model="categoryServiceValue.sort">
                                </el-input-number>
                            </form-item>
                        </el-card>
                        <el-card class="mb-3" body-class="p-2" header="Превью">
                            <v-upload-image v-model="categoryServiceValue.image"
                                            :model_id="categoryServiceValue.id"
                                            :model_type="model"
                                            group="preview"
                            />
                        </el-card>
                        <div class="mb-2">
                            <Drawer title="SEO" button="Seo">
                                <template v-slot:body>
                                    <seo-component v-model="categoryServiceValue.seo" :errors="errors"></seo-component>
                                </template>
                            </Drawer>
                            <Drawer title="Галерея" button="Галерея">
                                <template v-slot:body>
                                    <v-upload-editor-images v-model="imagesData"
                                                            :model_id="categoryServiceValue.id"
                                                            :model_type="model"
                                                            group="editor"
                                    ></v-upload-editor-images>
                                </template>
                            </Drawer>
                        </div>
                    </div>
                    <div class="mb-2">
                        <el-button :loading="loading" @click="save" type="primary">
                            Сохранить
                        </el-button>
                    </div>
                </div>
            </el-col>
        </el-row>
    </el-form>
</template>

<script>
import SeoComponent from "../../../../components/seo/SeoComponent.vue";
import MainLayout from "../../../../Layouts/MainLayout.vue";
import {router} from "@inertiajs/vue3";
import HandleErrorsMixin from "../../../../Shared/Mixins/HandleErrorsMixin";
import FormItem from "../../../../components/UI/Form/FormItem.vue";
import VUploadImage from "../../../../components/UI/Form/VUploadImage.vue";
import VEditor from "../../../../components/UI/Form/VEditor.vue";
import FormAlias from "../../../../components/UI/Form/FormAlias.vue";
import Drawer from "../../../../components/UI/Feedback/Drawer.vue";
import {ElNotification} from "element-plus";
import VUploadEditorImages from "../../../../components/UI/Form/VUploadEditorImages.vue";

export default {
    name: "Edit",
    layout: MainLayout,
    mixins: [HandleErrorsMixin],
    props: {
        model: null,
        categoryService: null,
        images: null
    },
    data() {
        return {
            loading: false,
            imagesData: this.images.data,
            categoryServiceValue: {
                name: null,
                alias: null,
                image: null,
                description: '',
                seo: null,
                sort: 0
            },
            aliasInRealTimeUpdate: true,
        }
    },
    components: {
        VUploadEditorImages,
        Drawer, FormAlias, VEditor, VUploadImage, FormItem,
        MainLayout,
        SeoComponent,
    },
    mounted() {
        if (this.categoryService) {
            this.categoryServiceValue = this.categoryService.data
            if (this.categoryService.data.name) {
                this.aliasInRealTimeUpdate = false
            }
        }
    },
    methods: {
        save() {
            this.loading = true
            this.errors = []
            if (this.categoryService) {
                this.update().finally(() => {
                    this.loading = false
                })
            } else {
                this.store().finally(() => {
                    this.loading = false
                })
            }
        },
        async update() {
            await axios.patch(route('admin.services.category.update', this.categoryService.data.id), this.categoryServiceValue).then((response) => {
                this.categoryServiceValue = response.data.data
                ElNotification.success({message: 'Категория сохранена', position: 'bottom-right'});
            }).catch((error) => {
                this.handleErrors(error)
            })
        },
        async store() {
            await axios.post(route('admin.services.category.store'), this.categoryServiceValue).then((response) => {
                router.visit(route('admin.services.category.edit', response.data.data.id));
                ElNotification.success({message: 'Категория создана', position: 'bottom-right'});
            }).catch((error) => {
                this.handleErrors(error)
            })
        }
    }
}
</script>

<style scoped>

</style>
