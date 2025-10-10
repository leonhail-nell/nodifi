// get percentage fees on an array
export const getPercentageFees = ({
  fees,
}: {
  fees: Array<App.ReferralHubs.Data.Responses.ReferralFees.PercentageFeeData>;
}) => {
  return fees.map((fee) => ({
    amount: fee?.amount ? fee.amount.toString() : null,
    maximum: fee.maximum?.value ?? null,
  }));
};
