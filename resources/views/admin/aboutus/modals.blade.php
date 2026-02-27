<!-- Add Card Modal -->
<div class="modal fade" id="addCardModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Card</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.aboutus.cards.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Icon Class</label>
                        <input type="text" class="form-control" name="icon" placeholder="e.g., fas fa-star" required>
                        <small class="text-muted">Use FontAwesome icon classes</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Heading</label>
                        <input type="text" class="form-control" name="heading" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Card</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Card Modal -->
<div class="modal fade" id="editCardModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Card</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCardForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Icon Class</label>
                        <input type="text" class="form-control" name="icon" id="edit_card_icon" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Heading</label>
                        <input type="text" class="form-control" name="heading" id="edit_card_heading" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="edit_card_description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Card</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Achievement Modal -->
<div class="modal fade" id="addAchievementModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Achievement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.aboutus.achievements.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Number</label>
                        <input type="text" class="form-control" name="number" placeholder="e.g., 100+" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Achievement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Achievement Modal -->
<div class="modal fade" id="editAchievementModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Achievement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editAchievementForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Number</label>
                        <input type="text" class="form-control" name="number" id="edit_achievement_number" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" id="edit_achievement_title" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Achievement</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Team Modal -->
<div class="modal fade" id="addTeamModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Team Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addTeamForm" action="{{ route('admin.aboutus.teams.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="team_image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="team_image" name="image" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label for="team_name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="team_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="team_post" class="form-label">Post</label>
                        <input type="text" class="form-control" id="team_post" name="post" required>
                    </div>
                    <div class="mb-3">
                        <label for="team_description" class="form-label">Description</label>
                        <textarea class="form-control" id="team_description" name="description" rows="3" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addTeamForm" class="btn btn-primary">Add Member</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Team Modal -->
<div class="modal fade" id="editTeamModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Team Member</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editTeamForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="edit_team_image" class="form-label">Image</label>
                        <input type="file" class="form-control" id="edit_team_image" name="image" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                    <div class="mb-3">
                        <label for="edit_team_name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="edit_team_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_team_post" class="form-label">Position</label>
                        <input type="text" class="form-control" id="edit_team_post" name="post" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_team_description" class="form-label">Description</label>
                        <textarea class="form-control" id="edit_team_description" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Member</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Journey Modal -->
<div class="modal fade" id="addJourneyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Journey</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.aboutus.journeys.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Icon Class</label>
                                <input type="text" class="form-control" name="icon" placeholder="e.g., fas fa-calendar" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Year</label>
                                <input type="text" class="form-control" name="year" placeholder="e.g., 2020" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Title 1</label>
                                <input type="text" class="form-control" name="title1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Title 2</label>
                                <input type="text" class="form-control" name="title2" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Journey Description</label>
                        <textarea class="form-control" name="journey_description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Journey</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Journey Modal -->
<div class="modal fade" id="editJourneyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Journey</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editJourneyForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Icon Class</label>
                                <input type="text" class="form-control" name="icon" id="edit_journey_icon" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Year</label>
                                <input type="text" class="form-control" name="year" id="edit_journey_year" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Title 1</label>
                                <input type="text" class="form-control" name="title1" id="edit_journey_title1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Title 2</label>
                                <input type="text" class="form-control" name="title2" id="edit_journey_title2" required>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Journey Description</label>
                        <textarea class="form-control" name="journey_description" id="edit_journey_journey_description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Journey</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Edit Card
    document.querySelectorAll('.edit-card').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const card = JSON.parse(this.dataset.card);
            
            document.getElementById('edit_card_icon').value = card.icon || '';
            document.getElementById('edit_card_heading').value = card.heading || '';
            document.getElementById('edit_card_description').value = card.description || '';
            
            document.getElementById('editCardForm').action = `{{ url('admin/aboutus/cards') }}/${card.id}`;
            
            new bootstrap.Modal(document.getElementById('editCardModal')).show();
        });
    });

    // Edit Achievement
    document.querySelectorAll('.edit-achievement').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const achievement = JSON.parse(this.dataset.achievement);
            
            document.getElementById('edit_achievement_number').value = achievement.number || '';
            document.getElementById('edit_achievement_title').value = achievement.title || '';
            
            document.getElementById('editAchievementForm').action = `{{ url('admin/aboutus/achievements') }}/${achievement.id}`;
            
            new bootstrap.Modal(document.getElementById('editAchievementModal')).show();
        });
    });

    // Edit Team
    document.querySelectorAll('.edit-team').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const team = JSON.parse(this.dataset.team);
            
            document.getElementById('edit_team_name').value = team.name || '';
            document.getElementById('edit_team_post').value = team.post || '';
            document.getElementById('edit_team_description').value = team.description || '';
            
            document.getElementById('editTeamForm').action = `{{ url('admin/aboutus/teams') }}/${team.id}`;
            
            new bootstrap.Modal(document.getElementById('editTeamModal')).show();
        });
    });

    // Edit Journey
    document.querySelectorAll('.edit-journey').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const journey = JSON.parse(this.dataset.journey);
            
            document.getElementById('edit_journey_icon').value = journey.icon || '';
            document.getElementById('edit_journey_year').value = journey.year || '';
            document.getElementById('edit_journey_title1').value = journey.title1 || '';
            document.getElementById('edit_journey_title2').value = journey.title2 || '';
            document.getElementById('edit_journey_journey_description').value = journey.journey_description || '';
            
            document.getElementById('editJourneyForm').action = `{{ url('admin/aboutus/journeys') }}/${journey.id}`;
            
            new bootstrap.Modal(document.getElementById('editJourneyModal')).show();
        });
    });

    // Delete functions
    document.querySelectorAll('.delete-card').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this card?')) {
                window.location.href = `{{ url('admin/aboutus/cards') }}/${this.dataset.id}/delete`;
            }
        });
    });

    document.querySelectorAll('.delete-achievement').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this achievement?')) {
                window.location.href = `{{ url('admin/aboutus/achievements') }}/${this.dataset.id}/delete`;
            }
        });
    });

    document.querySelectorAll('.delete-team').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this team member?')) {
                window.location.href = `{{ url('admin/aboutus/teams') }}/${this.dataset.id}/delete`;
            }
        });
    });

    document.querySelectorAll('.delete-journey').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to delete this journey?')) {
                window.location.href = `{{ url('admin/aboutus/journeys') }}/${this.dataset.id}/delete`;
            }
        });
    });
});
</script>