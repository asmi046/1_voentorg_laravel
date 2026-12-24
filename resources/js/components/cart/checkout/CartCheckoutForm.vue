<template>
    <div class="bascet_form">
        <h2>Контактные данные</h2>
        <form action="GET">
            <input
                v-model="bascetInfo.fio"
                name="fio"
                type="text"
                placeholder="Фамилия, Имя*"
            />
            <input
                v-model="bascetInfo.email"
                name="email"
                type="email"
                placeholder="e-mail"
            />
            <input
                v-model="bascetInfo.phone"
                v-mask="{ mask: '+7 (NNN) NNN-NN-NN', model: 'cpf' }"
                name="phone"
                type="text"
                placeholder="Телефон*"
            />
            <textarea
                v-model="bascetInfo.comment"
                name="comment"
                placeholder="Комментарий"
            ></textarea>

            <DeliverySelector
                v-model="deliveryType"
                :parcel-weight-grams="parcelWeightGrams"
                :parcel-cost="subtotal"
                @change="onDeliveryChange"
            />
            <br />
            <h3 class="cart_h3">Промокод</h3>
            <input
                v-model="bascetInfo.promokod"
                name="promo"
                type="text"
                placeholder="Введите промокод"
            />
            <button
                @click.prevent="$emit('apply-promocode')"
                class="button"
                type="submit"
            >
                Применить
            </button>

            <p v-if="promoMessage" :class="['promo_message', promoMessageType]">
                {{ promoMessage }}
            </p>
            <p v-if="promoDirty && promoApplied" class="promo_message info">
                Сумма корзины изменилась, скидка будет пересчитана.
            </p>

            <!-- <div class="page_manager_info in_cart">
                <p>
                    Уточнить цену и наличие товара вы можете по телефону
                    <br /><a href="tel:+79510849233">+7 (951) 084-92-33</a>
                    Пн. - Пт. с 9 до 18.00 по МСК
                </p>
            </div> -->

            <div class="pay_information">
                <p>
                    После оформления вы автоматически перейдете на страницу
                    оплаты сервиса ЮKassa, где сможете выбрать удобный способ
                    оплаты.
                </p>                <div class="pay_icons">
                    <img
                        :src="`${assetUrl}images/icons/pay_system/ykassa.svg`"
                        alt="pay icons"
                    />
                    <img
                        :src="`${assetUrl}images/icons/pay_system/sber-pay.svg`"
                        alt="pay icons"
                    />
                    <img
                        :src="`${assetUrl}images/icons/pay_system/sbp.svg`"
                        alt="pay icons"
                    />
                </div>
            </div>

            <br />
            <hr />
            <br />
            <ul v-show="errorList.length != 0" class="errors_list">
                <li v-for="item in errorList" :key="item">{{ item }}</li>
            </ul>
            <button
                @click.prevent="submitOrder"
                class="button"
                type="submit"
            >
                Оформить заказ
            </button>
            <span
                :class="{ active: loadet }"
                class="btnLoaderCart shoved"
            ></span>
            <div class="policy_agree">
                <label class="policy_agree_item">
                    <input
                        v-model="agreePolicy"
                        type="checkbox"
                        name="agree_policy"
                    />
                    <span>
                        Я согласен(на) с
                        <a
                            v-if="policyPage"
                            :href="policyPage.url"
                            target="_blank"
                            >политикой конфиденциальности</a
                        >
                        <template v-else>политикой конфиденциальности</template>
                        <b>*</b>
                    </span>
                </label>
                <label class="policy_agree_item">
                    <input
                        v-model="agreePersonal"
                        type="checkbox"
                        name="agree_personal_data"
                    />
                    <span>
                        Я согласен(на) на
                        <a
                            v-if="personalDataPage"
                            :href="personalDataPage.url"
                            target="_blank"
                            >обработку персональных данных</a
                        >
                        <template v-else>обработку персональных данных</template>
                        <b>*</b>
                    </span>
                </label>
                <label class="policy_agree_item">
                    <input
                        v-model="agreeMailing"
                        type="checkbox"
                        name="agree_mailing"
                    />
                    <span>
                        Я согласен(на) получать
                        <a
                            v-if="mailingPage"
                            :href="mailingPage.url"
                            target="_blank"
                            >информационные и рекламные сообщения</a
                        >
                        <template v-else
                            >информационные и рекламные сообщения</template
                        >
                    </span>
                </label>
                <p class="policy">* — обязательное для оформления заказа</p>
            </div>
        </form>
    </div>
</template>

<script setup>
import { computed, ref } from "vue";
import DeliverySelector from "../delivery/DeliverySelector.vue";

defineProps({
    bascetInfo: {
        type: Object,
        required: true,
    },
    promoMessage: {
        type: String,
        required: true,
    },
    promoMessageType: {
        type: String,
        required: true,
    },
    promoDirty: {
        type: Boolean,
        required: true,
    },
    promoApplied: {
        type: Boolean,
        required: true,
    },
    errorList: {
        type: Array,
        required: true,
    },
    loadet: {
        type: Boolean,
        required: true,
    },
    parcelWeightGrams: {
        type: Number,
        required: true,
    },
    subtotal: {
        type: Number,
        default: 0,
    },
});
const assetUrl = window.Laravel?.assetUrl || "/";
const storageUrl = window.Laravel?.storageUrl || "/storage/";

const policyPages = window.policyPages || [];
const policyPage =
    policyPages.find((p) => (p.slug || p.url || "").includes("politika")) ||
    policyPages.find((p) =>
        (p.anchor + " " + p.title).toLowerCase().includes("политик"),
    );
const personalDataPage =
    policyPages.find((p) =>
        (p.slug || p.url || "").includes("obrabotku-personalnyh"),
    ) ||
    policyPages.find((p) =>
        (p.anchor + " " + p.title).toLowerCase().includes("персональных"),
    );
const mailingPage =
    policyPages.find((p) =>
        (p.slug || p.url || "").includes("reklamnye"),
    ) ||
    policyPages.find((p) =>
        (p.anchor + " " + p.title).toLowerCase().includes("реклам"),
    );

const agreePolicy = ref(false);
const agreePersonal = ref(false);
const agreeMailing = ref(false);

const submitOrder = () => {
    emit("submit-order", {
        agree_policy: agreePolicy.value,
        agree_personal_data: agreePersonal.value,
        agree_mailing: agreeMailing.value,
    });
};

const deliveryType = ref("pickup");

const onDeliveryChange = (payload) => {
    emit("delivery-change", payload);
};

const emit = defineEmits([
    "apply-promocode",
    "submit-order",
    "delivery-change",
]);
</script>

<style>
.policy_agree {
    margin-top: 15px;
}

.policy_agree_item {
    display: flex !important;
    width: 100% !important;
    align-items: flex-start;
    justify-content: flex-start;
    gap: 10px;
    margin-bottom: 10px;
    font-size: 14px;
    line-height: 1.4;
    cursor: pointer;
}

.policy_agree_item input {
    width: auto !important;
    margin: 2px 0 0 0 !important;
    flex-shrink: 0;
}

.policy_agree_item span {
    display: inline;
}

.policy_agree_item a {
    text-decoration: underline;
}
</style>
