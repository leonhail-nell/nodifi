// get flat fees on an array
export const getFlatFees = ({ fees }: { fees: Array<App.ReferralHubs.Data.Responses.ReferralFees.FlatFeeData> }) => {
  return fees.map((f) => ({
    minimumNaf: f?.minimumNaf?.value ?? null,
    maximumNaf: f?.maximumNaf?.value ?? null,
    feePaid: f.feePaid.value,
  }));
};
