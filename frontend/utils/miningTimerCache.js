// Saves the mining timer times per category, so the timer can start at once on the next visit.
const KEY_PREFIX = 'miningTimerState_';

export const saveTimerState = (id, state) => {
  try {
    if (!state || !state.end_time) return;
    localStorage.setItem(KEY_PREFIX + id, JSON.stringify({
      start_time: state.start_time,
      end_time: state.end_time,
      server_time: state.server_time,
      savedAt: Date.now(),
    }));
  } catch (e) {}
};

export const readTimerState = (id) => {
  try {
    const raw = localStorage.getItem(KEY_PREFIX + id);
    if (!raw) return null;
    const data = JSON.parse(raw);
    if (!data || !data.end_time || !data.savedAt) return null;

    // Move the saved times forward by the time that passed, so the countdown stays correct
    const passed = Date.now() - data.savedAt;
    const shift = (value) => {
      const time = new Date(value).getTime();
      return Number.isFinite(time) ? new Date(time + passed).toISOString() : value;
    };

    return {
      start_time: shift(data.start_time),
      end_time: shift(data.end_time),
      server_time: shift(data.server_time),
    };
  } catch (e) {
    return null;
  }
};
