import { t } from 'i18next';
import { setLocale } from 'yup';

setLocale({
  mixed: {
    notOneOf: (params) => t('schema.error.valid', { value: params.label }),
    oneOf: (params) => t('schema.error.valid', { value: params.label }),
    required: (params) => t('schema.error.required', { value: params.label }),
    notType: (params) => t('schema.error.valid', { value: params.label }),
  },
});
