import ChevronRight from '@mui/icons-material/ChevronRight';
import { ButtonBase, Chip, Stack, Typography } from '@mui/material';
import { Link } from 'react-router-dom';

type BankStatementNavButtonProps = {
  bankStatementRequest: App.BankStatements.Data.Responses.ClientExistingRequestRowData;
  routePath: string;
};

export const BankStatementNavButton = ({ routePath, bankStatementRequest }: BankStatementNavButtonProps) => {
  return (
    <ButtonBase
      component={Link}
      to={routePath}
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

        {!bankStatementRequest.isCompleted && <ChevronRight />}
      </Stack>
    </ButtonBase>
  );
};
