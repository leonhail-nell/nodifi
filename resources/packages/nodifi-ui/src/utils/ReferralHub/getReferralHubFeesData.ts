import { EnumsReferralHubsReferralHubFeeType } from '@/types/enums';
import { getFlatFees, getPercentageFees } from '@/utils';

export const getReferralHubFeesData = (
  data: App.ReferralHubs.Data.ReferralHubData | App.ReferralHubs.Data.ReferralHubAgreementData
) => {
  return data.fees.map((fee) => ({
    loanType: fee.loanType,
    feeType: fee.feeType,
    flatFee:
      fee.feeType === EnumsReferralHubsReferralHubFeeType.FlatFee
        ? getFlatFees({ fees: fee.fees as App.ReferralHubs.Data.Responses.ReferralFees.FlatFeeData[] })
        : [],
    percentageFee:
      fee.feeType === EnumsReferralHubsReferralHubFeeType.Percentage
        ? getPercentageFees({ fees: fee.fees as App.ReferralHubs.Data.Responses.ReferralFees.PercentageFeeData[] })
        : [],
  }));
};
