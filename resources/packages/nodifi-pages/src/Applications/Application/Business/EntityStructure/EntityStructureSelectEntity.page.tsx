import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  ItemSelector,
  ItemSelectorItem,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useValidatedParams,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useMatch, useNavigate } from 'react-router-dom';

const EntityStructureSelectEntity = () => {
  const { application } = useValidatedParams(['application']);
  const navigate = useNavigate();
  const isGuarantorRoutes = useMatch('/v2/applications/:application/individual/guarantor/*');

  const entityTypes = useMemo(
    () => [
      {
        id: 'organisation',
        label: 'Organisation',
        value: isGuarantorRoutes
          ? paths.applications.application.individual.guarantor.create.business.href(application)
          : paths.applications.application.business.entityStructure.create.business.href(application),
      },
      {
        id: 'individual',
        label: 'Individual',
        value: isGuarantorRoutes
          ? paths.applications.application.individual.guarantor.create.individual.href(application)
          : paths.applications.application.business.entityStructure.create.individual.href(application),
      },
    ],
    [application, isGuarantorRoutes]
  );

  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <PageHeader>
        <NavigationBack
          label={'Entity Structure'}
          to={
            isGuarantorRoutes
              ? paths.applications.application.individual.guarantor.href(application)
              : paths.applications.application.business.entityStructure.href(application)
          }
        />
        <PageTitle title={isGuarantorRoutes ? 'Add Guarantor' : 'Add Entity'} />
      </PageHeader>

      <PageContent paddingY={2}>
        <ItemSelector items={entityTypes} onClick={(type: ItemSelectorItem<string>) => navigate(type.value)} />
      </PageContent>
    </PageContainer>
  );
};

export default EntityStructureSelectEntity;
