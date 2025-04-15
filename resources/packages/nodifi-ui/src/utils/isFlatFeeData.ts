// determine object if a flat fee data
export const isFlatFeeData = (
  fee:
    | App.ReferralHubs.Data.Responses.ReferralFees.FlatFeeData
    | App.ReferralHubs.Data.Responses.ReferralFees.PercentageFeeData
): fee is App.ReferralHubs.Data.Responses.ReferralFees.FlatFeeData => {
  return 'feePaid' in fee;
};
