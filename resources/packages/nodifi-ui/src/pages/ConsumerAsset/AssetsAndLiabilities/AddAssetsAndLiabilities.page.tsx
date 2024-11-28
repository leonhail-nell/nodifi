import {
  AccordionSelectorItem,
  AddAssetAndLiabilitiesForm,
  AddAssetForm,
  AddInvestmentForm,
  AddLiabilityForm,
  AddOwnerOccupiedForm,
  AssetsAndLiabilitiesTypeSelector,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { AssetsAndLiabilitiesTypeSelectorValue } from '@/constants';
import { useNode, useApplicants as usePeopleApplicants } from '@/hooks';
import {
  NodifiEnumKindsBusiness,
  NodifiEnumKindsPerson,
  TypeOfNodifiEnumKindsBusiness,
  TypeOfNodifiEnumKindsPerson,
} from '@/types/enums';
import { memo, useCallback, useMemo, useState } from 'react';
import { useParams } from 'react-router-dom';

type AddAssetsAndLiabilitiesProps = {
  household?: boolean;
  commercialAsset?: boolean;
  backButtonProps: {
    to: string;
  };
};

export const AddAssetsAndLiabilities = ({
  backButtonProps,
  commercialAsset = false,
  household = false,
}: AddAssetsAndLiabilitiesProps) => {
  const { application, node: nodeId, person } = useParams();
  const { data: node } = useNode(application, nodeId);
  const { data: dataApplicants } = usePeopleApplicants(application);
  const [showSelector, setShowSelector] = useState(true);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>>();

  const handleTypeSelected = useCallback((item: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>) => {
    if (!item.value) return;

    setShowSelector(!!item.children);
    setCurrentValue(item);
  }, []);

  const name = useMemo(() => node?.entity.name, [node?.entity.name]);

  const noChildren = useMemo(() => !currentValue?.children?.find((child) => child?.children), [currentValue?.children]);

  const pageTitle = useMemo(() => {
    if (showSelector) {
      return 'Add Asset or Liability';
    }

    return 'Add Record';
  }, [showSelector]);

  const subTitle = useMemo(() => {
    if (showSelector) {
      switch (commercialAsset) {
        case true:
          return name ?? 'Business';
        default:
          return household ? 'Household' : (name ?? 'Applicant');
      }
    }

    return currentValue?.value.subtitle;
  }, [commercialAsset, currentValue?.value.subtitle, household, name, showSelector]);

  const applicants = useMemo(() => {
    if (commercialAsset && node) {
      return [node];
    }

    return dataApplicants ?? [];
  }, [commercialAsset, dataApplicants, node]);

  // If the application is commercial asset we expect the assignedTo kinds to be either people or businesses
  // If the application is consumer asset we expect the assignedTo kinds to always be people
  const assignedToKind = useMemo(() => {
    if (!commercialAsset) {
      return NodifiEnumKindsPerson.Person;
    }

    return node?.entity.parentKind.id === NodifiEnumKindsBusiness.Business
      ? NodifiEnumKindsBusiness.Business
      : NodifiEnumKindsPerson.Person;
  }, [commercialAsset, node]);

  const assignedTo = useMemo(() => {
    if (commercialAsset && node?.entity.id) {
      return [node.entity.id];
    }

    if (person) {
      return household ? applicants.map((applicant) => applicant.entity.id) : [person];
    }

    return [];
  }, [applicants, commercialAsset, household, node?.entity.id, person]);

  return (
    <PageContainer size={showSelector ? 'xs' : 'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack to={backButtonProps.to} label="Assets & Liabilities" />

        <PageTitle title={pageTitle} subtitle={subTitle} />
      </PageHeader>

      <PageContent pb={0}>
        {currentValue && !showSelector ? (
          <ComponentMapper
            option={currentValue.value}
            applicants={applicants}
            assignedTo={assignedTo}
            assignedToKind={assignedToKind}
            backButtonProps={backButtonProps}
          />
        ) : (
          <AssetsAndLiabilitiesTypeSelector onSelected={handleTypeSelected} noChildren={noChildren} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export type ComponentMapperProps = {
  option: AssetsAndLiabilitiesTypeSelectorValue;
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  assignedTo: string[];
  assignedToKind: Extract<TypeOfNodifiEnumKindsPerson, '4-1'> | Extract<TypeOfNodifiEnumKindsBusiness, '5-1'>;
  backButtonProps: {
    to: string;
  };
};

export type ComponentMapperFormProps = Pick<
  ComponentMapperProps,
  'applicants' | 'assignedTo' | 'assignedToKind' | 'backButtonProps'
>;

export const ComponentMapper = memo(
  ({ option, applicants, assignedToKind, backButtonProps, assignedTo }: ComponentMapperProps) => {
    switch (option.type) {
      case 'AssetForm':
        return (
          <AddAssetForm
            kind={option.kind}
            applicants={applicants}
            assignedTo={assignedTo}
            assignedToKind={assignedToKind}
            backButtonProps={backButtonProps}
          />
        );
      case 'LiabilityForm':
        return (
          <AddLiabilityForm
            kind={option.kind}
            applicants={applicants}
            assignedToKind={assignedToKind}
            assignedTo={assignedTo}
            backButtonProps={backButtonProps}
          />
        );
      case 'AssetAndLiabilityForm':
        return (
          <AddAssetAndLiabilitiesForm
            kind={option.kind}
            liability={option.liability}
            applicants={applicants}
            assignedTo={assignedTo}
            assignedToKind={assignedToKind}
            backButtonProps={backButtonProps}
          />
        );
      case 'MortgageOwnerOccupiedForm':
        return (
          <AddOwnerOccupiedForm
            applicants={applicants}
            liability={option.liability}
            assignedTo={assignedTo}
            assignedToKind={assignedToKind}
            backButtonProps={backButtonProps}
          />
        );
      case 'PropertyInvestmentForm':
        return (
          <AddInvestmentForm
            applicants={applicants}
            liability={option.liability}
            assignedTo={assignedTo}
            assignedToKind={assignedToKind}
            backButtonProps={backButtonProps}
          />
        );
      default:
        throw new Error('No mapping defined for this form type');
    }
  }
);
