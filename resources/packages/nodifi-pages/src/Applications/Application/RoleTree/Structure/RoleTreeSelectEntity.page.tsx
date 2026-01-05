import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ItemSelector,
  ItemSelectorItem,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicationType,
  useFeatureAccess,
  useValidatedParams,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { Navigate, useNavigate } from 'react-router';

const RoleTreeSelectEntity = () => {
  const { application } = useValidatedParams(['application']);
  const { isCommercial, isIndividualForBusiness } = useApplicationType();
  const { isAccessible } = useFeatureAccess();
  const navigate = useNavigate();

  const backRoutePath = useMemo(() => {
    if (isIndividualForBusiness) {
      return paths.applications.application.individual.guarantor.href(application);
    }

    if (isCommercial) {
      return paths.applications.application.commercial.discovery.href(application);
    }

    return paths.applications.application.business.entityStructure.href(application);
  }, [application, isCommercial, isIndividualForBusiness]);

  const organisationRoutePath = useMemo(() => {
    if (isIndividualForBusiness) {
      return paths.applications.application.individual.guarantor.create.business.href(application);
    }

    if (isCommercial) {
      return paths.applications.application.commercial.discovery.spvCreate.organisation.href(application);
    }

    return paths.applications.application.business.entityStructure.create.business.href(application);
  }, [application, isCommercial, isIndividualForBusiness]);

  const individualRoutePath = useMemo(() => {
    if (isIndividualForBusiness) {
      return paths.applications.application.individual.guarantor.create.individual.href(application);
    }

    if (isCommercial) {
      return paths.applications.application.commercial.discovery.spvCreate.individual.href(application);
    }

    return paths.applications.application.business.entityStructure.create.individual.href(application);
  }, [application, isCommercial, isIndividualForBusiness]);

  const entityTypes = useMemo(
    () => [
      {
        id: 'organisation',
        label: 'Organisation',
        value: organisationRoutePath,
      },
      {
        id: 'individual',
        label: 'Individual',
        value: individualRoutePath,
      },
    ],
    [individualRoutePath, organisationRoutePath]
  );

  if (!isAccessible('commercialSoleTrader') && isCommercial) {
    return (
      <Navigate
        to={paths.applications.application.commercial.discovery.spvCreate.organisation.href(application)}
        replace
      />
    );
  }

  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={'Entity Structure'} to={backRoutePath} />}
          title={isIndividualForBusiness ? 'Add Guarantor' : 'Add Entity'}
        />
      </PageHeader>

      <PageContent paddingY={2}>
        <ItemSelector items={entityTypes} onClick={(type: ItemSelectorItem<string>) => navigate(type.value)} />
      </PageContent>
    </PageContainer>
  );
};

export default RoleTreeSelectEntity;
