import { isFlatFeeData } from './isFlatFeeData';

// get percentage fees on an array
export const getPercentageFees = ({
  fees,
}: {
  fees: Array<
    | App.ReferralHubs.Data.Responses.ReferralFees.FlatFeeData
    | App.ReferralHubs.Data.Responses.ReferralFees.PercentageFeeData
  >;
}) => {
  return fees
    .map(
      (fee) =>
        !isFlatFeeData(fee) && {
          amount: fee?.amount ? fee.amount.toString() : null,
          maximum: fee.maximum?.value ?? null,
        }
    )
    .filter(Boolean);
};
