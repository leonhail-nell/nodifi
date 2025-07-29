import RemoveCircleOutline from '@mui/icons-material/RemoveCircleOutline';
import ShuffleOutlined from '@mui/icons-material/ShuffleOutlined';
import { Button, Stack } from '@mui/material';

interface PeopleActionsProps {
  onClickRemoveFromApplication: () => void;
  onClickChangeToApplicant: () => void;
  onClickChangeToNonBorrowingSpouse: () => void;
  removeFromApplication?: boolean;
  changeToApplicant?: boolean;
  changeToNonBorrowingSpouse?: boolean;
}

export const PeopleActions = ({
  onClickRemoveFromApplication,
  onClickChangeToApplicant,
  onClickChangeToNonBorrowingSpouse,
  removeFromApplication,
  changeToApplicant,
  changeToNonBorrowingSpouse,
}: PeopleActionsProps) => {
  const showActions = removeFromApplication || changeToApplicant || changeToNonBorrowingSpouse;

  return (
    showActions && (
      <Stack
        direction={{ xs: 'column', sm: 'row' }}
        spacing={1}
        alignItems={'self-start'}
        padding={1}
        border={'solid'}
        borderColor={(theme) => theme.palette.grey[300]}
        borderRadius={1}
        sx={{ borderWidth: 1 }}
      >
        {removeFromApplication && (
          <Button startIcon={<RemoveCircleOutline />} color={'error'} onClick={onClickRemoveFromApplication}>
            Remove From Application
          </Button>
        )}
        {changeToApplicant && (
          <Button startIcon={<ShuffleOutlined />} color={'info'} onClick={onClickChangeToApplicant}>
            Change To Applicant
          </Button>
        )}
        {changeToNonBorrowingSpouse && (
          <Button startIcon={<ShuffleOutlined />} color={'info'} onClick={onClickChangeToNonBorrowingSpouse}>
            Change To Non-Borrowing Spouse
          </Button>
        )}
      </Stack>
    )
  );
};
