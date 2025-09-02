import { paths } from '@/routes/paths';
import ChevronRight from '@mui/icons-material/ChevronRight';
import { ButtonBase, Chip, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

type BankStatementNavButtonProps = {
  applicationId: string;
  bankStatementRequest: App.BankStatements.Data.Responses.ClientExistingRequestRowData;
};

export const BankStatementNavButton = ({ applicationId, bankStatementRequest }: BankStatementNavButtonProps) => {
  return (
    <ButtonBase
      component={Link}
      to={paths.applications.application.individual.bankStatements.href(applicationId, bankStatementRequest.hash)}
      disabled={bankStatementRequest.isCompleted}
      sx={{
        py: 2,
        width: '100%',
      }}
    >
      <Stack width={'100%'} direction={'row'} alignItems={'center'} spacing={2}>
        <Typography variant={'body2'} width={'100%'} textAlign={'left'}>
          {bankStatementRequest.subjectNames}
        </Typography>

        {bankStatementRequest.isCompleted ? (
          <Chip label={'Completed'} color={'success'} variant={'light'} size={'small'} />
        ) : (
          <Chip label={'Pending'} color={'info'} variant={'light'} size={'small'} />
        )}

        <ChevronRight />
      </Stack>
    </ButtonBase>
  );
};
