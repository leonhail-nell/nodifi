import { Stack } from '@mui/material';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { PageContainer, PrimaryBorrowerRequiredPrompt, useFeatureAccess, useValidatedParams } from '@nodifi/ui';

const NoPrimaryEntity = () => {
  const { application } = useValidatedParams(['application']);
  const { isAccessible } = useFeatureAccess();

  return (
    <PageContainer size={'sm'} disableGutters={false}>
      <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'} width={350}>
          <PrimaryBorrowerRequiredPrompt
            primaryButtonLink={paths.applications.application.commercial.enquiry.primaryEntity.create.href(application)}
            showSecondaryButton={isAccessible('commercialSoleTrader')}
            secondaryButtonLink={paths.applications.application.commercial.enquiry.primaryIndividual.create.href(
              application
            )}
          />
        </Stack>
      </Stack>
    </PageContainer>
  );
};

export default NoPrimaryEntity;
