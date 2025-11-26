import { t } from '@nodifi/i18n';
import { EnumsBrandLogoPreference } from '@nodifi/types';
import z from 'zod';

export const imageFileSchema = (maxFileSizeKB = 512) =>
  z
    .instanceof(File, {
      error: t('common.required', { ns: 'fields', field: 'Image' }),
    })
    .nullable()
    .refine(
      (file) => {
        if (!file) {
          return true;
        }
        return file.type.startsWith('image/');
      },
      {
        error: t('file.imageType', { ns: 'fields' }),
      }
    )
    .refine(
      (file) => {
        if (!file) {
          return true;
        }
        return file.size <= maxFileSizeKB * 1024;
      },
      {
        error: t('file.maxSize', { ns: 'fields', maxSize: `${maxFileSizeKB}KB` }),
      }
    );

const validHex = (value: string) => /^#[0-9A-F]{6}$/i.test(value);

export const groupSettingsThemeSchema = z.object({
  lightLogo: imageFileSchema(),
  darkLogo: imageFileSchema(),
  appIcon: imageFileSchema(),
  introducerPortalHeroImage: imageFileSchema(2000),
  primaryColour: z
    .string({
      error: t('common.required', { ns: 'fields', field: 'Primary' }),
    })
    .min(1, { error: t('common.required', { ns: 'fields', field: 'Primary' }) })
    .refine(validHex, {
      error: t('colourPicker.invalidHex', { ns: 'fields' }),
    }),
  secondaryColour: z
    .string({
      error: t('common.required', { ns: 'fields', field: 'Secondary' }),
    })
    .min(1, { error: t('common.required', { ns: 'fields', field: 'Secondary' }) })
    .refine(validHex, {
      error: t('colourPicker.invalidHex', { ns: 'fields' }),
    }),
  tertiaryColour: z
    .string({
      error: t('common.required', { ns: 'fields', field: 'Accent colour' }),
    })
    .min(1, { error: t('common.required', { ns: 'fields', field: 'Accent' }) })
    .refine(validHex, {
      error: t('colourPicker.invalidHex', { ns: 'fields' }),
    }),
  sidebar: z.object({
    main: z
      .string({
        error: t('common.required', { ns: 'fields', field: 'Background' }),
      })
      .min(1, { error: t('common.required', { ns: 'fields', field: 'Background' }) })
      .refine(validHex, {
        error: t('colourPicker.invalidHex', { ns: 'fields' }),
      }),
    contrast: z
      .string({
        error: t('common.required', { ns: 'fields', field: 'Contrast' }),
      })
      .min(1, {
        error: t('common.required', { ns: 'fields', field: 'Contrast' }),
      })
      .refine(validHex, {
        error: t('colourPicker.invalidHex', { ns: 'fields' }),
      }),
    contrastText: z
      .string({
        error: t('common.required', { ns: 'fields', field: 'Contrast text' }),
      })
      .min(1, {
        error: t('common.required', { ns: 'fields', field: 'Contrast text' }),
      })
      .refine(validHex, {
        error: t('colourPicker.invalidHex', { ns: 'fields' }),
      }),
    logoPreference: z.nativeEnum(EnumsBrandLogoPreference),
  }),
});

export type GroupSettingsThemeSchemaType = z.infer<typeof groupSettingsThemeSchema>;
