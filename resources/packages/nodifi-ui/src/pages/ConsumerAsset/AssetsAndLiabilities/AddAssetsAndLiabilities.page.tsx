import {
  NodifiEnumKindsBusiness,
  NodifiEnumKindsPerson,
  TypeOfNodifiEnumKindsBusiness,
  TypeOfNodifiEnumKindsPerson,
} from '@nodifi/types';
import { memo, useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AccordionSelectorItem,
  AddAssetForm,
  AddAssetsAndLiabilitiesForm,
  AddInvestmentForm,
  AddLiabilityForm,
  AddOwnerOccupiedForm,
  AssetsAndLiabilitiesTypeSelector,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '../../../components';
import { AssetsAndLiabilitiesTypeSelectorValue } from '../../../constants';
import { useNode, useApplicants as usePeopleApplicants } from '../../../hooks';

type AddAssetsAndLiabilitiesProps = {
  household?: boolean;
  isCommercial?: boolean;
  backButtonProps: {
    to: string;
  };
};

export const AddAssetsAndLiabilities = ({
  backButtonProps,
  isCommercial = false,
  household = false,
}: AddAssetsAndLiabilitiesProps) => {
  const { application, node: nodeId, person } = useParams();
  const navigate = useNavigate();
  const { data: node } = useNode(application, nodeId);
  const { data: dataApplicants } = usePeopleApplicants(application);
  const [showSelector, setShowSelector] = useState(true);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>>();

  const handleTypeSelected = useCallback((item: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>) => {
    if (!item.value) return;

    setShowSelector(!!item.children);
    setCurrentValue(item);
  }, []);

  const handleBack = useCallback(() => {
    if (currentValue && !showSelector) {
      setShowSelector(true);
      setCurrentValue(undefined);
      return;
    }

    navigate(backButtonProps.to);
  }, [backButtonProps.to, currentValue, navigate, showSelector]);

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
      switch (isCommercial) {
        case true:
          return name ?? 'Business';
        default:
          return household ? 'Household' : (name ?? 'Applicant');
      }
    }

    return currentValue?.value.subtitle;
  }, [isCommercial, currentValue?.value.subtitle, household, name, showSelector]);

  const applicants = useMemo(() => {
    if (isCommercial && node) {
      return [node];
    }

    return dataApplicants ?? [];
  }, [isCommercial, dataApplicants, node]);

  // If the application is commercial asset we expect the assignedTo kinds to be either people or businesses
  // If the application is consumer asset we expect the assignedTo kinds to always be people
  const assignedToKind = useMemo(() => {
    if (!isCommercial) {
      return NodifiEnumKindsPerson.Person;
    }

    return node?.entity.parentKind.id === NodifiEnumKindsBusiness.Business
      ? NodifiEnumKindsBusiness.Business
      : NodifiEnumKindsPerson.Person;
  }, [isCommercial, node]);

  const assignedTo = useMemo(() => {
    if (isCommercial && node?.entity.id) {
      return [node.entity.id];
    }

    if (person) {
      return household ? applicants.map((applicant) => applicant.entity.id) : [person];
    }

    return [];
  }, [applicants, isCommercial, household, node?.entity.id, person]);

  const handleOnSuccess = useCallback(() => {
    setShowSelector(true);
    setCurrentValue(undefined);
  }, [setShowSelector, setCurrentValue]);

  return (
    <PageContainer size={showSelector ? 'xs' : 'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack onClick={handleBack} label="Assets & Liabilities" />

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
            onSuccess={handleOnSuccess}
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
  onSuccess?: () => void;
};

export type ComponentMapperFormProps = Pick<
  ComponentMapperProps,
  'applicants' | 'assignedTo' | 'assignedToKind' | 'backButtonProps' | 'onSuccess'
>;

export const ComponentMapper = memo(
  ({ option, applicants, assignedToKind, backButtonProps, assignedTo, onSuccess }: ComponentMapperProps) => {
    switch (option.type) {
      case 'AssetForm':
        return (
          <AddAssetForm
            kind={option.kind}
            applicants={applicants}
            assignedTo={assignedTo}
            assignedToKind={assignedToKind}
            backButtonProps={backButtonProps}
            onSuccess={onSuccess}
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
            onSuccess={onSuccess}
          />
        );
      case 'AssetAndLiabilityForm':
        return (
          <AddAssetsAndLiabilitiesForm
            kind={option.kind}
            liability={option.liability}
            applicants={applicants}
            assignedTo={assignedTo}
            assignedToKind={assignedToKind}
            backButtonProps={backButtonProps}
            onSuccess={onSuccess}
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
            onSuccess={onSuccess}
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
            onSuccess={onSuccess}
          />
        );
      default:
        throw new Error('No mapping defined for this form type');
    }
  }
);
