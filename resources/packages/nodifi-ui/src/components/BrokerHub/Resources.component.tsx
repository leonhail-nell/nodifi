import { Stack } from '@mui/material';
import { useEffect, useState } from 'react';
import { LoadingStatus } from '../../constants';
import { useBoxToken } from '../../hooks';
import { PageLoader } from '../common/Page/PageLoader';
import { ContentExplorer } from '../ContentExplorer.component';

interface ResourcesProps {
  boxFolderId: string;
}

export const Resources = ({ boxFolderId }: ResourcesProps) => {
  const {
    getBoxToken: { data, status },
  } = useBoxToken({ folderId: boxFolderId });

  const [boxToken, setBoxToken] = useState<string | null>(null);

  useEffect(() => {
    if (status === LoadingStatus.Pending) return;

    if (data) {
      setBoxToken(data.boxToken);
    }
  }, [boxFolderId, status, data]);

  const boxSettings = {
    boxFolderId,
    boxToken,
  };

  return (
    <Stack direction="column">
      <PageLoader isLoading={!boxToken} />
      {boxToken && <ContentExplorer {...boxSettings} />}
    </Stack>
  );
};
