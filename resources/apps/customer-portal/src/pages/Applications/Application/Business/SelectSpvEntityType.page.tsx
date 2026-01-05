import { NavigationBack } from '@/components/common/NavigationBack.component';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  ItemSelector,
  ItemSelectorItem,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useNavigation,
  useValidatedParams,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useMatch, useNavigate } from 'react-router';

const SelectSpvEntityType = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams(['application']);
  const isGuarantorRoutes = useMatch('/applications/:application/individual/guarantor/*');

  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      isGuarantorRoutes
        ? navigate(paths.applications.application.individual.guarantor.href(application))
        : navigate(paths.applications.application.business.href(application)),
    navigateLabel: isGuarantorRoutes ? 'Guarantors' : 'Business',
  });

  const entityTypes = useMemo(
    () => [
      {
        id: 'organisation',
        label: 'Organisation',
        value: isGuarantorRoutes
          ? paths.applications.application.individual.guarantor.create.business.href(application)
          : paths.applications.application.business.entities.create.business.href(application),
      },
      {
        id: 'individual',
        label: 'Individual',
        value: isGuarantorRoutes
          ? paths.applications.application.individual.guarantor.create.individual.href(application)
          : paths.applications.application.business.entities.create.individual.href(application),
      },
    ],
    [application, isGuarantorRoutes]
  );

  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Add Entity'}
        />
      </PageHeader>

      <PageContent paddingY={2}>
        <ItemSelector items={entityTypes} onClick={(type: ItemSelectorItem<string>) => navigate(type.value)} />
      </PageContent>
    </PageContainer>
  );
};

export default SelectSpvEntityType;
