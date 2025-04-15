import {
  NodifiBrokerBibleEnumsCategory,
  NodifiBrokerBibleEnumsIndustry,
  TypeOfNodifiBrokerBibleEnumsCategory,
  TypeOfNodifiBrokerBibleEnumsIndustry,
} from '@nodifi/types';
import { kebabCase } from 'lodash';
import { useCallback } from 'react';
import { useNavigate } from 'react-router-dom';
import { IndustryNameMap } from '../../constants';
import { useBrokerHubContext } from '../../providers';
import { NavigationCard } from '../Cards/NavigationCard.component';

export const IndustryCards = () => {
  const { classification, setIndustry } = useBrokerHubContext();
  const navigate = useNavigate();

  const handleClick = useCallback(
    (industry: TypeOfNodifiBrokerBibleEnumsIndustry) => {
      setIndustry(industry);
      navigate(`/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry/${kebabCase(industry)}`);
    },
    [navigate, setIndustry]
  );

  const IndustryCardMap = new Map([
    [
      NodifiBrokerBibleEnumsCategory.Health,
      () => (
        <>
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Medical]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.Medical)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.AlliedHealth]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.AlliedHealth)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Pharmacy]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.Pharmacy)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Specialist]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.Specialist)}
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
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.Accounting)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.FinancialPlanning]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.FinancialPlanning)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Legal]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.Legal)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.InsuranceBroking]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.InsuranceBroking)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.FinanceBroking]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.FinanceBroking)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.RealEstate]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.RealEstate)}
            isListSelection
          />
        </>
      ),
    ],
    [
      NodifiBrokerBibleEnumsCategory.PropertyDevelopment,
      () => (
        <>
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.CommercialConstruction]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.CommercialConstruction)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.PreDevelopment]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.PreDevelopment)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.VacantLand]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.VacantLand)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.ResidualStock]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.ResidualStock)}
            isListSelection
          />
        </>
      ),
    ],
    [
      NodifiBrokerBibleEnumsCategory.CommercialInvestment,
      () => (
        <>
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.LeaseDoc]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.LeaseDoc)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.SmallBusiness]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.SmallBusiness)}
            isListSelection
          />
          <NavigationCard
            title={IndustryNameMap[NodifiBrokerBibleEnumsIndustry.Commercial]}
            onClick={() => handleClick(NodifiBrokerBibleEnumsIndustry.Commercial)}
            isListSelection
          />
        </>
      ),
    ],
  ]);

  return <>{IndustryCardMap.get(classification as TypeOfNodifiBrokerBibleEnumsCategory)?.()}</>;
};
