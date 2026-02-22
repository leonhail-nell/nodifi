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
        sx={{ textTransform: 'capitalize' }}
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
    />
  );
};
