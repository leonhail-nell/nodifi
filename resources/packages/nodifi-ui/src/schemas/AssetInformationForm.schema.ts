import {
  EnumsQuoteAssetType,
  EnumsQuoteElectricVehicle,
  NodifiEnumValuesCondition,
  NodifiEnumValuesSaleType,
} from '@nodifi/types';
import { addYears } from 'date-fns';
import { find, parseInt } from 'lodash';
import z from 'zod';
import { heavyVehicleSubtypeOptions, leisureGoodsSubtypeOptions, otherEquipmentSubtypeOptions } from '../constants';

export const assetInformationFormSchema = z
  .object({
    assetType: z.nativeEnum(EnumsQuoteAssetType, {
      error: 'Asset Type required',
    }),
    assetSubtype: z
      .string({
        error: 'Asset Subtype required',
      })
      .optional(),
    vendorType: z.enum(
      [NodifiEnumValuesSaleType.Dealer, NodifiEnumValuesSaleType.PrivateSale, NodifiEnumValuesSaleType.Refinance],
      {
        error: 'Vendor Type required',
      }
    ),
    assetCondition: z.enum([NodifiEnumValuesCondition.New, NodifiEnumValuesCondition.Used], {
      error: 'Asset Condition required',
    }),
    vehicleKnown: z
      .boolean({
        error: 'Vehicle Known required',
      })
      .optional(),
    assetNvic: z
      .string({
        error: 'Vehicle required',
      })
      .optional(),
    assetRetailValue: z.string().optional(),
    assetDealerValue: z.string().optional(),
    yearOfManufacture: z
      .string({
        error: 'Year of manufacture is required.',
      })
      .length(4, { error: 'Year of manufacture is required.' })
      .superRefine((value, ctx) => {
        const year = parseInt(value);

        if (year <= 1900 || year >= addYears(new Date(), 2).getFullYear()) {
          ctx.addIssue({
            code: z.ZodIssueCode.custom,
            message: `Year of manufacture must be after 1900 and before ${addYears(new Date(), 2).getFullYear()}.`,
          });
        }
      }),
    electricVehicle: z
      .enum([EnumsQuoteElectricVehicle.No, EnumsQuoteElectricVehicle.FullElectric, EnumsQuoteElectricVehicle.PHEV], {
        error: 'Electric Vehicle required',
      })
      .optional(),
  })
  .superRefine((value, ctx) => {
    if (
      value.assetType === EnumsQuoteAssetType.LeisureGoods &&
      !find(leisureGoodsSubtypeOptions, (i) => i.value === value.assetSubtype)
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Asset Subtype not valid',
        path: ['assetSubtype'],
      });
    }

    if (
      value.assetType === EnumsQuoteAssetType.HeavyVehicles &&
      !find(heavyVehicleSubtypeOptions, (i) => i.value === value.assetSubtype)
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Asset Subtype not valid',
        path: ['assetSubtype'],
      });
    }

    if (
      value.assetType === EnumsQuoteAssetType.OtherEquipment &&
      !find(otherEquipmentSubtypeOptions, (i) => i.value === value.assetSubtype)
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Asset Subtype not valid',
        path: ['assetSubtype'],
      });
    }

    if (value.assetType === EnumsQuoteAssetType.MotorVehicle && value.vehicleKnown === true && !value.assetNvic) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Vehicle required',
        path: ['assetNvic'],
      });
    }

    if (
      value.assetType === EnumsQuoteAssetType.MotorVehicle &&
      value.vehicleKnown === false &&
      !value.yearOfManufacture
    ) {
      ctx.addIssue({
        code: z.ZodIssueCode.custom,
        message: 'Year of manufacture required',
        path: ['yearOfManufacture'],
      });
    }
  });

export type AssetInformationFormSchemaType = z.infer<typeof assetInformationFormSchema>;
