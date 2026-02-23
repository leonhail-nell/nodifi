import LinkOffOutlined from '@mui/icons-material/LinkOffOutlined';
import LinkOutlined from '@mui/icons-material/LinkOutlined';
import { Chip } from '@mui/material';

type LinkStatusChipProps = {
  isLinked: boolean;
  linkedContactName?: string;
  onClick: () => void;
};

export const LinkStatusChip = ({ isLinked, linkedContactName, onClick }: LinkStatusChipProps) => {
  if (isLinked) {
    return (
      <Chip
        icon={<LinkOutlined />}
        label={linkedContactName}
        size={'small'}
        color={'success'}
        variant={'light'}
        clickable
        onClick={onClick}
        sx={(theme) => ({
          textTransform: 'capitalize',
          '&:hover': {
            backgroundColor: theme.palette.green[900],
            color: theme.palette.green[100],
          },
        })}
      />
    );
  }

  return (
    <Chip
      icon={<LinkOffOutlined />}
      label={'Not linked to contact'}
      size={'small'}
      variant={'light'}
      color={'warning'}
      clickable
      onClick={onClick}
      sx={(theme) => ({
        '&:hover': {
          backgroundColor: theme.palette.orange[900],
          color: theme.palette.orange[100],
        },
      })}
    />
  );
};
