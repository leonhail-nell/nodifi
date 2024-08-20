import { isFlatFeeData } from './isFlatFeeData';

// get flat fees on an array
export const getFlatFees = ({
  fees,
}: {
  fees: Array<
    | App.ReferralHubs.Data.Responses.ReferralFees.FlatFeeData
    | App.ReferralHubs.Data.Responses.ReferralFees.PercentageFeeData
  >;
}) => {
  return fees
    .map(
      (f) =>
        isFlatFeeData(f) && {
          minimumNaf: f?.minimumNaf?.value ?? null,
          maximumNaf: f?.maximumNaf?.value ?? null,
          feePaid: f.feePaid.value,
        }
    )
    .filter(Boolean);
};
