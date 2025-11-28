import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import {
  NavigationBack,
  PageActions,
  PageContainer,
  PageHeader,
  PageTitle,
  usePrimaryIndividual,
  useValidatedParams,
} from '@nodifi/ui';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';

const CreateAndUpdatePrimaryIndividual = () => {
  const { application } = useValidatedParams(['application']);
  const { id } = useParams();
  const navigate = useNavigate();
  usePrimaryIndividual(application, id);

  const isExistingIndividual = useMemo(() => !!id, [id]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader paddingX={2}>
        <NavigationBack label={'Enquiry'} to={paths.applications.application.commercial.enquiry.href(application)} />

        <PageTitle title={isExistingIndividual ? 'Edit Primary Individual' : 'Add Primary Individual'} />
      </PageHeader>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () => console.log('Save primary individual'),
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.applications.application.commercial.enquiry.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default CreateAndUpdatePrimaryIndividual;
