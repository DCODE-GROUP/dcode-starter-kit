<template>
  <AppLayout :title="translate('account.profile')">
    <form class="max-w-xl rounded-lg bg-white p-6 shadow-sm" @submit.prevent="submit">
      <div class="flex flex-col gap-5">
        <DsgInput v-model="form.first_name" name="first_name" label="First name" :errors="form.errors.first_name" autocomplete="given-name" />
        <DsgInput v-model="form.middle_name" name="middle_name" label="Middle name" :errors="form.errors.middle_name" autocomplete="additional-name" />
        <DsgInput v-model="form.last_name" name="last_name" label="Last name" :errors="form.errors.last_name" autocomplete="family-name" />
        <DsgInput v-model="form.email" type="email" name="email" :label="translate('auth.fields.email')" :errors="form.errors.email" autocomplete="email" />
        <div class="flex flex-col gap-1">
          <DsgInputSelect
            v-model="selectedTimezone"
            :options="timezoneOptions"
            :label="translate('account.timezone.label')"
            :errors="form.errors.timezone"
            :allow-empty="false"
            :validate-on-load="false"
            searchable
            size="sm"
            data-test="timezone"
          />
          <p class="text-sm text-gray-600">{{ translate("account.timezone.hint") }}</p>
          <button
            v-if="browserTimezone && browserTimezone !== form.timezone"
            type="button"
            class="self-start text-sm underline"
            data-test="use-browser-timezone"
            @click="form.timezone = browserTimezone"
          >
            {{ translate("account.timezone.use_browser", { zone: browserTimezone }) }}
          </button>
        </div>
        <DsgButton type="submit" :label="translate('account.update')" />
      </div>
    </form>
  </AppLayout>
</template>

<script setup lang="ts">
import { computed } from "vue";
import { useForm } from "@inertiajs/vue3";
import { DsgButton, DsgInput, DsgInputSelect } from "@dsg";
import { route } from "ziggy-js";
import AppLayout from "@layouts/App.vue";
import { useLaravelLocale } from "@composables/useLaravelLocale";
import type { DcodeUser } from "../../types";

interface Option {
  id: string | number;
  label: string;
  value: string | number;
}

const props = defineProps<{ user: DcodeUser; timezones: Option[]; default_timezone: string }>();
const { trans: translate } = useLaravelLocale();
const form = useForm({
  first_name: props.user.first_name ?? "",
  middle_name: props.user.middle_name ?? "",
  last_name: props.user.last_name ?? "",
  email: props.user.email,
  timezone: props.user.timezone ?? "",
});

const defaultOption = computed<Option>(() => ({
  id: "",
  value: "",
  label: translate("account.timezone.default", { zone: props.default_timezone }),
}));
const timezoneOptions = computed<Option[]>(() => [defaultOption.value, ...props.timezones]);

/** The select reads and writes an option while the form keeps only its value, where nothing chosen means the application default. */
const selectedTimezone = computed<Option>({
  get: () => timezoneOptions.value.find((option) => option.value === form.timezone) ?? defaultOption.value,
  set: (option) => (form.timezone = option ? String(option.value) : ""),
});

/** The zone this browser is in, when it is one the application knows, so a person can take it instead of finding it in the list. */
const browserTimezone = computed<string | null>(() => {
  const zone = Intl.DateTimeFormat().resolvedOptions().timeZone;

  return props.timezones.some((option) => option.value === zone) ? zone : null;
});

const submit = (): void => form.patch(route("profile.update"));
</script>
