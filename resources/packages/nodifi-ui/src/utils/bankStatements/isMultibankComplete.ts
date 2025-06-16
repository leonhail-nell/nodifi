export const isMultibankComplete = (message: MessageEvent<unknown>): boolean => {
  try {
    if (typeof message.data !== 'string') {
      return false;
    }

    const json = JSON.parse(message.data);

    return json.event === 'submit_all' && json.status === 'success';
  } catch {
    return false;
  }
};
