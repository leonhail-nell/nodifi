import { Stack } from '@mui/material';
import { PageContainer, PrimaryEntityRequiredPrompt } from '@nodifi/ui';
import { useMemo } from 'react';
import { useMatch } from 'react-router-dom';

const NoPrimaryEntity = () => {
  const isCreditPaperRoutes = useMatch('/v2/applications/:application/commercial/credit-papers/*');
  const isFeasibilityRoutes = useMatch('/v2/applications/:application/commercial/feasibility/*');
  const isScenarioRoutes = useMatch('/v2/applications/:application/commercial/scenarios/*');

  const description = useMemo(() => {
    if (isCreditPaperRoutes) return 'Please add a primary entity prior to adding a credit paper.';
    if (isFeasibilityRoutes) return 'Please add a primary entity prior to adding feasibility tools.';
    if (isScenarioRoutes) return 'Please add a primary entity prior to adding a scenario.';

    return 'Please add a primary entity prior to completing the discovery step.';
  }, [isCreditPaperRoutes, isFeasibilityRoutes, isScenarioRoutes]);

  return (
    <PageContainer size="sm" disableGutters={false}>
      <Stack width={'100%'} height={'100%'} direction={'row'} justifyContent={'center'} alignContent={'center'}>
        <Stack alignContent={'center'} justifyContent={'center'} width={350}>
          <PrimaryEntityRequiredPrompt description={description} />
        </Stack>
      </Stack>
    </PageContainer>
  );
};

export default NoPrimaryEntity;
