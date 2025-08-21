import { useCallback, useState } from 'react';
import { Modal } from '../../constants';
import { useModal, usePaginatedApplicationNotes } from '../../hooks';
import { ApplicationNoteList } from './ApplicationNoteList.component';
import { ApplicationNoteListDrawer } from './ApplicationNoteListDrawer.component';

type DesktopApplicationNotesProps = {
  applicationId: string;
};

export const DesktopApplicationNotes = ({ applicationId }: DesktopApplicationNotesProps) => {
  const [rowsPerPage, setRowsPerPage] = useState(15);
  const { data, hasNextPage, isFetching } = usePaginatedApplicationNotes(1, rowsPerPage, applicationId);
  const [note, setNote] = useState<App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData>();
  const [open] = useModal(Modal.ApplicationNoteDrawer);

  const handleLoadNextPage = useCallback(() => {
    setRowsPerPage((prev) => prev + 10);
  }, []);

  const handleClickMore = useCallback(
    (note: App.PartnerPortal.Referrals.Data.Responses.ApplicationNoteData) => {
      setNote(note);
      open();
    },
    [open]
  );

  return (
    <>
      <ApplicationNoteList
        notes={data?.data}
        onClickMore={handleClickMore}
        showLoadMoreButton={hasNextPage}
        loadNextPage={handleLoadNextPage}
        isLoading={isFetching}
      />

      <ApplicationNoteListDrawer note={note} />
    </>
  );
};
