import {defineStore} from "pinia";

export let usePostcardStore = defineStore('postcard', {
    state() {
        return {
            form: {
                id: null,
                shared_link: null,
                recipient_name: null,
                street_1: null,
                street_2: null,
                city: null,
                state: null,
                zip_code: null,
                message: null,
                cover_text: null,
                file: null,
                // recipient_name: 'pia',
                // street_1: 's1',
                // street_2: null,
                // city: 'kitchener',
                // state: 'ontario',
                // zip_code: 'N2M 5L9',
                // message: 'abc',
                // cover_text: 'Welcome to New york!',
            },
            errors: [],
        }
    },
    actions: {
        //Update postcard form object
        updateForm(data) {
            Object.assign(this.form, data);
        },

        //create / update postcard in database
        async store() {
            let requestData = this.$state.form;
            let url = requestData.id ? '/postcard/' + requestData.id : '/postcard';

            try {
                let {data} = await axios.post(url, requestData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                    },
                });
                this.updateForm(data.postcard);
                this.errors = [];
                return data.message;
            } catch ({response}) {
                // console.log("getting error == ", response.data);
                this.errors = response.data.errors;
            }
        },

        //load postcard from database by id or shared_link
        async loadPostcard(value, searchField = null) {
            let url = searchField == "shared_link" ? "/shared/postcard/" + value : "/postcard/" + value;
            try {
                let {data} = await axios.get(url);
                this.updateForm(data.postcard);
            } catch ({response}) {
                // console.log("getting error == ", response.data);
                this.errors = response.data.errors;
            }
        },
    }
});
