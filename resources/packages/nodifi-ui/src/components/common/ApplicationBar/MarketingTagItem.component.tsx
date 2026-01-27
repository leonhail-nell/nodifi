import RemoveCircleOutline from '@mui/icons-material/RemoveCircleOutline';
import { CircularProgress, IconButton, Stack, Typography } from '@mui/material';

interface MarketingTagItemProps {
  tag: App.Crm.Data.Responses.MarketingTagData;
  onDelete: (id: string) => void;
  isDeleting: boolean;
}

export const MarketingTagItem = ({ tag, onDelete, isDeleting }: MarketingTagItemProps) => (
  <Stack direction={'row'} alignItems={'center'} justifyContent={'space-between'} sx={{ py: 1.5, px: 2 }}>
    <Typography>{tag.name}</Typography>
    <IconButton
      size={'small'}
      onClick={() => onDelete(tag.id)}
      aria-label={`Remove ${tag.name} tag`}
      sx={{ color: 'error.main' }}
      disabled={isDeleting}
    >
      {isDeleting ? <CircularProgress size={20} /> : <RemoveCircleOutline sx={{ fontSize: 20 }} />}
    </IconButton>
  </Stack>
);
