import { Box, Stack } from '@mui/material';
import { tools as paths } from '@nodifi/paths/shared/tools.paths';
import {
  EquifaxContent,
  LenderResultsLogo,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageTitle,
  useCurrentUser,
} from '@nodifi/ui';

const Equifax = () => {
  const { isMyCRM } = useCurrentUser();

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          variant={'flexible'}
          startAdornment={
            <Stack justifyContent={'flex-start'} spacing={6}>
              {isMyCRM && <NavigationBack label="Tools" to={paths.tools.href()} />}
              <Box
                component="img"
                src={LenderResultsLogo.equifax}
                alt="Equifax"
                maxHeight={40}
                maxWidth={210}
                sx={{ mt: isMyCRM ? 0 : 2 }}
              />
            </Stack>
          }
        />
      </PageHeader>
      <EquifaxContent />
    </PageContainer>
  );
};

export default Equifax;
