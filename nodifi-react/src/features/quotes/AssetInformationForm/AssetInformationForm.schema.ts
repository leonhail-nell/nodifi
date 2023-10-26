import {
  EnumsQuoteAssetPurchaseType,
  EnumsQuoteAssetType,
  NodifiEnumKindsPurchase,
  TypeOfEnumsQuoteAssetType,
} from '@/types/enums';
import * as yup from 'yup';

export const assetInformationFormSchema = yup.object({
  assetType: yup.string().label('Asset type').default('').oneOf(Object.values(EnumsQuoteAssetType)),
  assetSubtype: yup
    .string()
    .label('Asset subtype')
    .default('')
    .when('assetType', {
      is: (assetType: TypeOfEnumsQuoteAssetType) =>
        assetType === 'Leisure Goods' || assetType === 'Heavy Vehicles' || assetType === 'Other Equipment',
      then: (schema) => schema.oneOf(Object.values(NodifiEnumKindsPurchase)).required(),
      otherwise: (schema) => schema.notRequired(),
    }),
  vendorType: yup.string().default('').required().oneOf(Object.values(EnumsQuoteAssetPurchaseType)),
  assetCondition: yup.string().default('').required().oneOf(['new', 'used']),
  vehicleKnown: yup
    .string()
    .label('Asset type')
    .default('')
    .when('assetType', {
      is: (assetType: TypeOfEnumsQuoteAssetType) => assetType === EnumsQuoteAssetType.MotorVehicle,
      then: (schema) => schema.oneOf(['true', 'false']),
      otherwise: (schema) => schema.notRequired(),
    }),
  nvic: yup
    .string()
    .label('Vehicle known')
    .default('')
    .when(['assetType', 'vehicleKnown'], {
      is: (assetType: TypeOfEnumsQuoteAssetType, vehicleKnown: string) =>
        assetType === EnumsQuoteAssetType.MotorVehicle && vehicleKnown === 'true',
      then: (schema) => schema.required(),
      otherwise: (schema) => schema.notRequired(),
    }),
  yearOfManufacture: yup
    .string()
    .label('Year of manufacture')
    .default('')
    .when(['assetType', 'vehicleKnown'], {
      is: (assetType: TypeOfEnumsQuoteAssetType, vehicleKnown: string) =>
        assetType !== EnumsQuoteAssetType.MotorVehicle || vehicleKnown === 'false',
      then: (schema) => schema.required(),
      otherwise: (schema) => schema.notRequired(),
    }),
});

export type AssetInformationSchemaType = yup.InferType<typeof assetInformationFormSchema>;

export const assetInformationFormDefaultValues = assetInformationFormSchema.cast({});
