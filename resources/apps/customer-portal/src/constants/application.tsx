import BeachAccess from '@mui/icons-material/BeachAccess';
import DirectionsCarFilled from '@mui/icons-material/DirectionsCarFilled';
import LocalShipping from '@mui/icons-material/LocalShipping';
import RequestQuote from '@mui/icons-material/RequestQuote';
import { EnumsApplicationsProductType } from '@nodifi/types';

export const ProductTypeIcon = {
  [EnumsApplicationsProductType.ConsumerLoan]: <DirectionsCarFilled />,
  [EnumsApplicationsProductType.PersonalLoan]: <BeachAccess />,
  [EnumsApplicationsProductType.ChattelMortgageSSA]: <LocalShipping />,
  [EnumsApplicationsProductType.RentalOperatingLease]: <LocalShipping />,
  [EnumsApplicationsProductType.LeaseNovatedLease]: <LocalShipping />,
  [EnumsApplicationsProductType.BusinessFunding]: <RequestQuote />,
  [EnumsApplicationsProductType.InsurancePremiumFunding]: <RequestQuote />,
  [EnumsApplicationsProductType.InvestmentCommercialProperty]: <RequestQuote />,
};
