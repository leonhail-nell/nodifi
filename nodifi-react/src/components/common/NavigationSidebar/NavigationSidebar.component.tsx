import { NavigationItem } from '@/components';
import { ApplicationListItems, NodeListItems } from '@/constants';
import { useNavigationContext } from '@/providers';
import { Button, List, Stack, Typography } from '@mui/material';
import { NavLink } from 'react-router-dom';
import { Node } from '../Node/Node.component';

export const NavigationSidebar = () => {
  const { application, node } = useNavigationContext();

  const ApplicationList = () => {
    if (!application) return null;

    return (
      <List>
        {ApplicationListItems[application.type]?.map((item, index) => (
          <NavLink key={index} to={item.route} relative="path">
            {({ isActive }) => <NavigationItem title={item.title} icon={item.icon} isActive={isActive} />}
          </NavLink>
        ))}
      </List>
    );
  };

  const NodeList = () => {
    if (!application || !node || !NodeListItems[application.type]) return null;

    return (
      <List>
        {NodeListItems[application?.type]?.[node.kind?.id]?.map((item, index) => (
          <NavLink key={index} to={item.route} relative="path">
            {({ isActive }) => <NavigationItem title={item.title} icon={item.icon} isActive={isActive} />}
          </NavLink>
        ))}
      </List>
    );
  };

  return (
    <Stack
      direction="column"
      spacing={2}
      sx={(theme) => ({
        minWidth: 256,
        paddingX: theme.spacing(2),
        paddingY: theme.spacing(3),
        width: theme.spacing(32),
        backgroundColor: theme.palette.grey[100],
      })}
    >
      <Typography variant="h3">Application</Typography>

      {node && (
        <Node
          primary
          hideDeleteAction
          data={{
            nodeId: node.id,
            kindName: node.entity.kind?.name,
            kindId: node.entity.kind?.id,
            partKindName: node.kind?.name,
            partKindId: node.kind?.id,
            abn: 'abn' in node.entity ? node.entity.abn : '',
            acn: 'acn' in node.entity ? node.entity.acn : '',
            mobileNumber: 'phone' in node.entity ? node.entity.phone : '',
            email: 'email' in node.entity ? node.entity.email : '',
          }}
        />
      )}

      <Stack spacing={0.25}>
        <Typography variant="body2">{application?.name}</Typography>
        <Typography>{application?.type}</Typography>
      </Stack>

      <Stack sx={{ flexGrow: 1, overflow: 'auto' }}>{node ? <NodeList /> : <ApplicationList />}</Stack>

      <Stack>
        <Button
          variant="contained"
          disableRipple
          disableElevation
          sx={(theme) => ({
            color: theme.palette.text.primary,
            backgroundColor: theme.palette.grey[200],
            '&:hover': {
              backgroundColor: theme.palette.grey[300],
            },
          })}
        >
          <Typography variant="body2">Save & Exit</Typography>
        </Button>
      </Stack>
    </Stack>
  );
};
