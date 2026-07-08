<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
     // GET /api/notifications
    public function index(Request $request): JsonResponse {
        $uid   = $request->user()->id;
        $query = Notification::where('user_id', $uid)->orderByDesc('created_at');

        if ($request->filled('unread')) $query->where('is_read', false);
        if ($request->filled('type'))   $query->where('type', $request->type);

        $unread = Notification::where('user_id',$uid)->where('is_read',false)->count();

        return $this->paginated(
            $query->paginate($request->get('limit',30)),
            'notifications'
        )->setData(array_merge(
            json_decode($query->paginate($request->get('limit',30))->toJson(), true),
            ['unread_count' => $unread]
        ));

        // Version simplifiée :
        $notifs = $query->paginate($request->get('limit',30));
        return response()->json([
            'success' => true,
            'message' => 'OK',
            'data'    => [
                'notifications' => $notifs->items(),
                'unread_count'  => $unread,
                'pagination'    => [
                    'total'        => $notifs->total(),
                    'per_page'     => $notifs->perPage(),
                    'current_page' => $notifs->currentPage(),
                    'last_page'    => $notifs->lastPage(),
                ],
            ],
        ]);
    }

    // PUT /api/notifications/{notification}/read
    public function markRead(Request $request, Notification $notification): JsonResponse {
        abort_unless($notification->user_id === $request->user()->id, 403, 'Non autorisé.');
        $notification->update(['is_read'=>true,'read_at'=>now()]);
        return $this->success(null, 'Notification lue.');
    }

    // PUT /api/notifications/read-all
    public function markAllRead(Request $request): JsonResponse {
        Notification::where('user_id',$request->user()->id)->where('is_read',false)
            ->update(['is_read'=>true,'read_at'=>now()]);
        return $this->success(null, 'Toutes les notifications marquées comme lues.');
    }

    // DELETE /api/notifications/{notification}
    public function destroy(Request $request, Notification $notification): JsonResponse {
        abort_unless($notification->user_id === $request->user()->id, 403, 'Non autorisé.');
        $notification->delete();
        return $this->success(null, 'Notification supprimée.');
    }
}
