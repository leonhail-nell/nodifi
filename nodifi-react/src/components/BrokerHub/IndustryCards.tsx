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
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.AlliedHealth]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.AlliedHealth)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Pharmacy]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.Pharmacy)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Specialist]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.Specialist)}
            isListSelection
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
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.FinancialPlanning]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.FinancialPlanning)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Legal]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.Legal)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.InsuranceBroking]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.InsuranceBroking)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.FinanceBroking]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.FinanceBroking)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.RealEstate]}
            onClick={() => setIndustry(NodifiBrokerBibleEnumsIndustry.RealEstate)}
            isListSelection
          />
        </>
      ),
    ],
  ]);

  return <>{IndustryCardMap.get(classification as TypeOfNodifiBrokerBibleEnumsCategory)?.()}</>;
};
