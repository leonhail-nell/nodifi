import BugReportOutlined from '@mui/icons-material/BugReportOutlined';
import { ListItem, ListItemButton, ListItemIcon, ListItemProps, ListItemText, Typography, styled } from '@mui/material';
import { useBugReport } from '../../hooks';

export const BugFeedbackListItem = styled(ListItem)(({ theme }) => ({
  backgroundColor: theme.palette.info.main,
  color: theme.palette.common.white,
  borderRadius: theme.spacing(1),
  paddingTop: 0,
  paddingBottom: 0,
  paddingLeft: 0,
  paddingRight: 0,
  overflow: 'hidden',
  marginBottom: theme.spacing(1),
  '> .MuiListItemButton-root': {
    '&:hover': {
      backgroundColor: theme.palette.info.dark,
      color: theme.palette.common.white,
      '> .MuiListItemIcon-root': {
        color: theme.palette.common.white,
      },
    },
    '> .MuiListItemIcon-root': {
      color: theme.palette.common.white,
    },
  },
}));

export const BugReportButton = (props: ListItemProps) => {
  const { bugReportUrl } = useBugReport();

  return (
    <BugFeedbackListItem {...props} onClick={() => window.open(bugReportUrl, '_blank', 'noreferrer')}>
      <ListItemButton>
        <ListItemIcon sx={{ justifyContent: 'flex-start', minWidth: 'inherit', marginRight: 0.75 }}>
          <BugReportOutlined />
        </ListItemIcon>

        <ListItemText>
          <Typography variant={'body2'}>Bug Report</Typography>
        </ListItemText>
      </ListItemButton>
    </BugFeedbackListItem>
  );
};
