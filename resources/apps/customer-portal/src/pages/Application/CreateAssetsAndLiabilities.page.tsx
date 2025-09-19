import { paths } from '@/routes/paths';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import {
  AccordionSelectorItem,
  AddAssetsAndLiabilitiesComponentMapperForm,
  AssetsAndLiabilitiesTypeSelector,
  AssetsAndLiabilitiesTypeSelectorValue,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicants,
} from '@nodifi/ui';
import { useCallback, useMemo, useState } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const CreateAssetsAndLiabilities = () => {
  const { application } = useParams();
  const [label, setLabel] = useState<string | null>(null);
  const [currentValue, setCurrentValue] = useState<AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>>();
  const navigate = useNavigate();
  const { data: applicants } = useApplicants(application);
  const noChildren = useMemo(() => !currentValue?.children?.find((child) => child?.children), [currentValue?.children]);
  const defaultApplicant = useMemo(() => (applicants?.length === 1 ? [applicants[0].entity.id] : []), [applicants]);

  const handleTypeSelected = useCallback(
    (item: AccordionSelectorItem<AssetsAndLiabilitiesTypeSelectorValue>) => {
      if (!item.value) return;

      if (!currentValue) {
        setLabel(item.label);
      }

      setCurrentValue(item);
    },
    [currentValue]
  );

  const handleOnSuccess = useCallback(() => {
    if (!application) {
      console.error('No application ID found');
      return;
    }

    navigate(paths.applications.application.individual.assetsAndLiabilities.household.href(application));
  }, [navigate, application]);

  if (!application) {
    return null;
  }

  return (
    <PageContainer size={currentValue && !currentValue.children ? 'lg' : 'sm'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          to={paths.applications.application.individual.assetsAndLiabilities.household.href(application)}
          label={'Assets & Liabilities'}
        />

        <PageTitle
          title={label ? `Add ${label}` : 'Add Asset or Liability'}
          subtitle={
            currentValue && !currentValue.children ? currentValue.value?.subtitle || currentValue.label : undefined
          }
        />
      </PageHeader>

      <PageContent>
        {currentValue && !currentValue.children ? (
          <AddAssetsAndLiabilitiesComponentMapperForm
            option={currentValue.value}
            applicants={applicants || []}
            assignedTo={defaultApplicant}
            assignedToKind={NodifiEnumKindsPerson.Person}
            backButtonProps={{
              to: paths.applications.application.individual.assetsAndLiabilities.household.href(application),
            }}
            onSuccess={handleOnSuccess}
          />
        ) : (
          <AssetsAndLiabilitiesTypeSelector onSelected={handleTypeSelected} noChildren={noChildren} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default CreateAssetsAndLiabilities;
