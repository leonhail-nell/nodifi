import { EnumsCommercialLendingConductRating } from '@/types/enums';

export const conductRatingOptions = [
  {
    label: EnumsCommercialLendingConductRating.VeryPoor,
    value: EnumsCommercialLendingConductRating.VeryPoor,
  },
  {
    label: EnumsCommercialLendingConductRating.Poor,
    value: EnumsCommercialLendingConductRating.Poor,
  },
  {
    label: EnumsCommercialLendingConductRating.Average,
    value: EnumsCommercialLendingConductRating.Average,
  },
  {
    label: EnumsCommercialLendingConductRating.Good,
    value: EnumsCommercialLendingConductRating.Good,
  },
  {
    label: EnumsCommercialLendingConductRating.Excellent,
    value: EnumsCommercialLendingConductRating.Excellent,
  },
] as const;
