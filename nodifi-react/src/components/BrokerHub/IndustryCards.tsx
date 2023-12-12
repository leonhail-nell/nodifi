import { NavigationCard } from '@/components';
import { IndustryNameMap } from '@/constants';
import { useBrokerHubContext } from '@/providers';
import {
  NodifiBrokerBibleEnumsCategory,
  NodifiBrokerBibleEnumsIndustry,
  TypeOfNodifiBrokerBibleEnumsCategory,
} from '@/types/enums';

export const IndustryCards = () => {
  const { classification, setIndustry } = useBrokerHubContext();

  const IndustryCardMap = new Map([
    [
      NodifiBrokerBibleEnumsCategory.Health,
      () => (
        <>
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Medical]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.Medical)}
            isLink
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.AlliedHealth]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.AlliedHealth)}
            isLink
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Pharmacy]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.Pharmacy)}
            isLink
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Specialist]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.Specialist)}
            isLink
          />
        </>
      ),
    ],
    [
      NodifiBrokerBibleEnumsCategory.ProfessionalServices,
      () => (
        <>
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Accounting]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.Accounting)}
            isLink
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.FinancialPlanning]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.FinancialPlanning)}
            isLink
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Legal]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.Legal)}
            isLink
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.InsuranceBroking]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.InsuranceBroking)}
            isLink
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.FinanceBroking]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.FinanceBroking)}
            isLink
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.RealEstate]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.RealEstate)}
            isLink
          />
        </>
      ),
    ],
  ]);

  return <>{IndustryCardMap.get(classification as TypeOfNodifiBrokerBibleEnumsCategory)?.()}</>;
};
