import { Button, Checkbox, Stack, styled } from '@mui/material';
import { TypeofReferralHubFilter } from '../../types';
import { SearchField } from '../Forms/SearchField.component';
import { ReferralTypesActionButton } from './ReferralTypesActionButton.component';

const StyledButton = styled(Button, {
  shouldForwardProp: (prop) => prop !== 'isActive',
})<{ isActive?: boolean }>(({ theme, isActive }) => ({
  justifyContent: 'flex-start',
  backgroundColor: isActive ? theme.palette.success.lighter : theme.palette.grey[100],
  color: isActive ? theme.palette.success.main : theme.palette.text.primary,
  borderColor: theme.palette.grey[100],
  ':hover': {
    backgroundColor: theme.palette.success.lighter,
  },
  '& .MuiButton-startIcon': { flexShrink: 0, marginX: 0 },
}));

export const ReferralHubSearchFilter = ({
  filter,
  onChange,
}: {
  filter: TypeofReferralHubFilter;
  onChange: (data: TypeofReferralHubFilter) => void;
}) => {
  return (
    <Stack spacing={3} mb={2}>
      <Stack spacing={2}>
        <SearchField onSearch={(name) => onChange({ ...filter, name: name })} />

        <Stack direction={'row'} alignItems={'center'} spacing={2}>
          <StyledButton
            variant={'light'}
            isActive={filter.hasAgreement}
            startIcon={
              <Checkbox
                size={'small'}
                color={'success'}
                sx={{ padding: 0, paddingRight: 0.5 }}
                checked={filter.hasAgreement}
              />
            }
            onClick={() => onChange({ ...filter, hasAgreement: !filter.hasAgreement })}
          >
            Existing Agreement
          </StyledButton>

          <ReferralTypesActionButton onChange={(loanTypes) => onChange({ ...filter, loanTypes: loanTypes })} />
        </Stack>
      </Stack>
    </Stack>
  );
};
